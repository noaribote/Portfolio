const fs = require('node:fs');
const path = require('node:path');
const dir = path.resolve(process.argv[2] || '.');
const modules = path.join(dir, 'node_modules');
const esbuild = require(path.join(modules, 'esbuild'));
const licenses = ['three', 'fflate'].map(pkg =>
    fs.readFileSync(path.join(modules, pkg, 'LICENSE'), 'utf8').trim()
).join('\n\n');

esbuild.buildSync({
    stdin: {
        resolveDir: dir,
        contents: `
export {AnimationMixer,PerspectiveCamera,WebGLRenderer,Scene,OrthographicCamera,DirectionalLight,AmbientLight,Box3,Vector3,Group,MathUtils} from 'three';
export {FBXLoader} from 'three/examples/jsm/loaders/FBXLoader.js';
export {SVGRenderer} from 'three/examples/jsm/renderers/SVGRenderer.js';
`
    },
    minify: true,
    format: 'esm',
    bundle: true,
    legalComments: 'none',
    banner: { js: '/*! Three.js r170 + FBXLoader + SVGRenderer, fflate 0.8.2\n'+licenses+'\n*/' },
    outfile: 'portfolio/js/vendor/three-fbx-0.170.0.min.js'
});
