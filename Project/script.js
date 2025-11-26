const canvas = document.getElementById("bg");
const gl = canvas.getContext("webgl");

function resize() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    gl.viewport(0, 0, canvas.width, canvas.height);
}

resize();
window.addEventListener("resize", resize);

// Shader fragment
const fragShaderSrc = `
precision highp float;
uniform vec2 u_res;
uniform float u_time;

float blob(vec2 uv, float speed, float scale) {
    return sin(uv.x * scale + u_time * speed) * cos(uv.y * scale + u_time * speed);
}

void main() {
    vec2 uv = gl_FragCoord.xy / u_res.xy;

    float b = 0.0;
    b += blob(uv, 1.2, 3.0);
    b += blob(uv, 0.7, 5.0);
    b += blob(uv, 1.5, 2.5);

    float intensity = smoothstep(0.2, 0.8, b);

    vec3 color = mix(vec3(0.05,0.06,0.10),
                     vec3(0.15,0.18,0.26), intensity);

    gl_FragColor = vec4(color, 1.0);
}
`;

function createShader(type, src) {
    let shader = gl.createShader(type);
    gl.shaderSource(shader, src);
    gl.compileShader(shader);
    return shader;
}

let fragShader = createShader(gl.FRAGMENT_SHADER, fragShaderSrc);
let vertShader = createShader(gl.VERTEX_SHADER, `
attribute vec4 position;
void main(){ gl_Position = position; }
`);

let program = gl.createProgram();
gl.attachShader(program, vertShader);
gl.attachShader(program, fragShader);
gl.linkProgram(program);
gl.useProgram(program);

let buffer = gl.createBuffer();
gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([
    -1, -1, 1, -1, -1, 1,
    -1, 1, 1, -1, 1, 1
]), gl.STATIC_DRAW);

let positionLoc = gl.getAttribLocation(program, "position");
gl.enableVertexAttribArray(positionLoc);
gl.vertexAttribPointer(positionLoc, 2, gl.FLOAT, false, 0, 0);

let uRes = gl.getUniformLocation(program, "u_res");
let uTime = gl.getUniformLocation(program, "u_time");

function render(t) {
    gl.uniform2f(uRes, canvas.width, canvas.height);
    gl.uniform1f(uTime, t * 0.001);
    gl.drawArrays(gl.TRIANGLES, 0, 6);
    requestAnimationFrame(render);
}

render(0);

/* THEME TOGGLE */
const toggle = document.getElementById("themeToggle");
let dark = true;

toggle.addEventListener("click", () => {
    dark = !dark;
    document.body.style.background = dark ? "#0f1117" : "#ffffff";
    document.body.style.color = dark ? "#cfd5ff" : "#222";
});
// Smooth Scroll (untuk anchor link)
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener("click", function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute("href")).scrollIntoView({
            behavior: "smooth"
        });
    });
});

// Scroll Reveal Animation
function revealOnScroll() {
    document.querySelectorAll(".reveal").forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
            el.classList.add("active");
        }
    });
}

window.addEventListener("scroll", revealOnScroll);
revealOnScroll();
