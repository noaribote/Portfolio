export async function createScene(THREE) {
    const zombie = await new THREE.FBXLoader().loadAsync('/assets/models/RunningZombie3D.fbx');
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, 1, 0.1, 1000);
    camera.position.z = 10;
    const light = new THREE.DirectionalLight(0xffffff, 3);
    light.position.set(5, 5, 10);
    scene.add(light, new THREE.AmbientLight(0xffffff, 2));

    zombie.scale.setScalar(0.01);
    const bounds = new THREE.Box3().setFromObject(zombie);
    zombie.position.sub(bounds.getCenter(new THREE.Vector3()));
    scene.add(zombie);
    const mixer = new THREE.AnimationMixer(zombie);
    if (zombie.animations.length) mixer.clipAction(zombie.animations[0]).play();

    let distance;
    function resize(width, height) {
        camera.aspect = width / height;
        const visibleHeight = 2 * Math.tan(THREE.MathUtils.degToRad(camera.fov / 2)) * camera.position.z;
        distance = 300 * visibleHeight / height;
    }

    function update(elapsed) {
        if (elapsed >= 1) return false;
        mixer.setTime(elapsed);
        const progress = THREE.MathUtils.smoothstep(elapsed, 0, 1);
        zombie.scale.setScalar(0.01 + 0.02 * progress);
        zombie.position.y = -distance * progress;
        return true;
    }

    return { scene, camera, resize, update };
}
