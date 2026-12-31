const container = document.querySelector('.seasonal-event');
if (container) {
    play(container).catch(error => {
        container.remove();
        console.warn('Animation saisonnière indisponible', error);
    });
}

async function play(container) {
    const { createScene, createCanvasScene } = await import(container.dataset.scene);
    const animation = createCanvasScene ? createCanvasScene() : await createThreeScene(createScene);
    container.appendChild(animation.element);

    function fit() {
        animation.resize(container.clientWidth, container.clientHeight);
    }

    let start;
    function animate(now) {
        start ??= now;
        if (animation.update((now - start) / 1000)) {
            requestAnimationFrame(animate);
        } else {
            window.removeEventListener('resize', fit);
            animation.dispose?.();
            container.remove();
        }
    }

    fit();
    window.addEventListener('resize', fit);
    if (document.hidden) {
        document.addEventListener('visibilitychange', () => requestAnimationFrame(animate), { once: true });
    } else {
        requestAnimationFrame(animate);
    }
}

async function createThreeScene(createScene) {
    const THREE = await import('../vendor/three-fbx-0.170.0.min.js?v=2');
    const { scene, camera, resize, update } = await createScene(THREE);
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('webgl2', { alpha: true, antialias: true });
    const renderer = context
        ? new THREE.WebGLRenderer({ canvas, context, alpha: true })
        : new THREE.SVGRenderer();
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

    function fit(width, height) {
        renderer.setSize(width, height, false);
        resize(width, height);
        camera.updateProjectionMatrix();
    }

    function render(elapsed) {
        if (!update(elapsed)) return false;
        renderer.render(scene, camera);
        return true;
    }

    function dispose() {
        const resources = new Set();
        scene.traverse(object => {
            if (object.geometry) resources.add(object.geometry);
            if (object.skeleton) resources.add(object.skeleton);
            for (const material of [object.material].flat()) {
                if (!material) continue;
                resources.add(material);
                for (const value of Object.values(material)) {
                    if (value?.isTexture) resources.add(value);
                }
            }
        });
        resources.forEach(resource => resource.dispose());
        renderer.dispose?.();
    }

    return { element: renderer.domElement, resize: fit, update: render, dispose };
}
