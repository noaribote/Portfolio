import * as THREE from '../vendor/three-fbx-0.170.0.min.js?v=2';

const container = document.querySelector('.seasonal-event');
if (container) {
    play(container).catch(error => {
        container.remove();
        console.warn('Animation saisonnière indisponible', error);
    });
}

async function play(container) {
    const { createScene } = await import(container.dataset.scene);
    const { scene, camera, resize, update } = await createScene(THREE);
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('webgl2', { alpha: true, antialias: true });
    const renderer = context
        ? new THREE.WebGLRenderer({ canvas, context, alpha: true })
        : new THREE.SVGRenderer();
    container.appendChild(renderer.domElement);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

    function fit() {
        const { clientWidth: width, clientHeight: height } = container;
        renderer.setSize(width, height, false);
        resize(width, height);
        camera.updateProjectionMatrix();
    }

    function cleanup() {
        window.removeEventListener('resize', fit);
        // Les copies d'un même cadeau partagent leurs ressources.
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
        container.remove();
    }

    let start;
    function animate(now) {
        start ??= now;
        if (!update((now - start) / 1000)) return cleanup();
        renderer.render(scene, camera);
        requestAnimationFrame(animate);
    }

    fit();
    window.addEventListener('resize', fit);
    if (document.hidden) {
        document.addEventListener('visibilitychange', () => requestAnimationFrame(animate), { once: true });
    } else {
        requestAnimationFrame(animate);
    }
}
