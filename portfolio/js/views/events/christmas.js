export async function createScene(THREE) {
    const loader = new THREE.FBXLoader();
    const models = await Promise.all(['present-noel', 'present', 'present-reverse'].map(
        name => loader.loadAsync(`/assets/models/presents/${name}.fbx`)
    ));
    const scene = new THREE.Scene();
    const camera = new THREE.OrthographicCamera();
    camera.position.z = 500;
    const light = new THREE.DirectionalLight(0xffffff, 3);
    light.position.set(5, 8, 10);
    scene.add(light, new THREE.AmbientLight(0xffffff, 2));

    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const { randFloat } = THREE.MathUtils;
    const randomSpin = () => (Math.random() < 0.5 ? -1 : 1) * randFloat(0.85, 1.4) * 2 * Math.PI;
    const gifts = [3, 0, 5, 2, 6, 1, 4].map((lane, i) => {
        const model = models[i % models.length].clone();
        const bounds = new THREE.Box3().setFromObject(model);
        model.position.sub(bounds.getCenter(new THREE.Vector3()));
        const pivot = new THREE.Group();
        pivot.add(model);
        scene.add(pivot);
        return {
            pivot, lane,
            height: bounds.max.y - bounds.min.y,
            size: randFloat(0.78, 1.1),
            delay: i * 0.3,
            duration: randFloat(1.45, 1.65),
            acceleration: randFloat(0.35, 0.65),
            drift: randFloat(-0.4, 0.4),
            tilt: randFloat(-0.45, 0.45),
            spinX: randomSpin(),
            spinY: randomSpin(),
        };
    });

    let width, height, size;
    function resize(viewWidth, viewHeight) {
        width = viewWidth;
        height = viewHeight;
        size = Math.min(104, width * 0.13, height * 0.15);
        Object.assign(camera, { left: 0, right: width, top: height, bottom: 0 });
        for (const gift of gifts) {
            gift.pivot.scale.setScalar(size * gift.size / gift.height);
        }
    }

    const margin = 100;
    function update(elapsed) {
        let finished = true;
        for (const { pivot, lane, delay, duration, acceleration, drift, tilt, spinX, spinY } of gifts) {
            const t = (elapsed - delay) / duration;
            if (t < 1) finished = false;
            pivot.visible = t >= 0 && t < 1;
            if (!pivot.visible) continue;

            const fall = reducedMotion ? t : t * (1 - acceleration + acceleration * t);
            const screenY = -margin + (height + 2 * margin) * fall;
            pivot.position.y = height - screenY;
            pivot.position.x = width * (lane + 0.5) / gifts.length;
            if (!reducedMotion) pivot.position.x += size * drift * (2 * t - 1);
            const rotation = reducedMotion ? t * 0.15 : t;
            pivot.rotation.set(0.4 + spinX * rotation, 0.6 + spinY * rotation, tilt);
        }
        return !finished;
    }

    return { scene, camera, resize, update };
}
