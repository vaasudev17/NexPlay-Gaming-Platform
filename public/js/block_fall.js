console.log("Block Fall JS Loading...");

class Stage {
    constructor() {
        this.container = document.getElementById('game');
        this.renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
        this.renderer.setSize(window.innerWidth, window.innerHeight);
        this.renderer.setClearColor('#D0CBC7', 1);
        this.container.appendChild(this.renderer.domElement);
        this.scene = new THREE.Scene();
        let aspect = window.innerWidth / window.innerHeight;
        let d = 20;
        this.camera = new THREE.OrthographicCamera(-d * aspect, d * aspect, d, -d, -100, 1000);
        this.camera.position.set(2, 2, 2);
        this.camera.lookAt(new THREE.Vector3(0, 0, 0));
        this.light = new THREE.DirectionalLight(0xffffff, 0.5);
        this.light.position.set(0, 499, 0);
        this.scene.add(this.light);
        this.softLight = new THREE.AmbientLight(0xffffff, 0.4);
        this.scene.add(this.softLight);
        window.addEventListener('resize', () => this.onResize());
        this.onResize();
    }
    setCamera(y, speed = 0.3) {
        if (typeof TweenLite !== 'undefined') {
            TweenLite.to(this.camera.position, speed, { y: y + 4, ease: Power1.easeInOut });
            TweenLite.to(this.camera.lookAt, speed, { y: y, ease: Power1.easeInOut });
        }
    }
    onResize() {
        this.renderer.setSize(window.innerWidth, window.innerHeight);
        let aspect = window.innerWidth / window.innerHeight;
        let d = 20;
        this.camera.left = -d * aspect;
        this.camera.right = d * aspect;
        this.camera.top = d;
        this.camera.bottom = -d;
        this.camera.updateProjectionMatrix();
    }
    render() { this.renderer.render(this.scene, this.camera); }
    add(elem) { this.scene.add(elem); }
    remove(elem) { this.scene.remove(elem); }
}

class Block {
    constructor(block) {
        this.STATES = { ACTIVE: 'active', STOPPED: 'stopped', MISSED: 'missed' };
        this.MOVE_AMOUNT = 12;
        this.dimension = { width: 10, height: 2, depth: 10 };
        this.position = { x: 0, y: 0, z: 0 };
        this.targetBlock = block;
        this.index = (this.targetBlock ? this.targetBlock.index : 0) + 1;
        this.workingPlane = this.index % 2 ? 'x' : 'z';
        this.workingDimension = this.index % 2 ? 'width' : 'depth';
        if (this.targetBlock) {
            this.dimension.width = this.targetBlock.dimension.width;
            this.dimension.depth = this.targetBlock.dimension.depth;
            this.position.x = this.targetBlock.position.x;
            this.position.z = this.targetBlock.position.z;
        }
        this.position.y = this.dimension.height * this.index;
        this.colorOffset = this.targetBlock ? this.targetBlock.colorOffset : Math.round(Math.random() * 100);
        if (!this.targetBlock) {
            this.color = 0x333344;
        } else {
            let offset = this.index + this.colorOffset;
            let r = Math.sin(0.3 * offset) * 55 + 200;
            let g = Math.sin(0.3 * offset + 2) * 55 + 200;
            let b = Math.sin(0.3 * offset + 4) * 55 + 200;
            this.color = new THREE.Color(r / 255, g / 255, b / 255);
        }
        this.state = this.index > 1 ? this.STATES.ACTIVE : this.STATES.STOPPED;
        this.speed = -0.1 - (this.index * 0.005);
        if (this.speed < -4) this.speed = -4;
        this.direction = this.speed;
        let geometry = new THREE.BoxGeometry(this.dimension.width, this.dimension.height, this.dimension.depth);
        geometry.applyMatrix(new THREE.Matrix4().makeTranslation(this.dimension.width / 2, this.dimension.height / 2, this.dimension.depth / 2));
        this.material = new THREE.MeshToonMaterial({ color: this.color, shading: THREE.FlatShading });
        this.mesh = new THREE.Mesh(geometry, this.material);
        this.mesh.position.set(this.position.x, this.position.y, this.position.z);
        if (this.state == this.STATES.ACTIVE) {
            this.position[this.workingPlane] = Math.random() > 0.5 ? -this.MOVE_AMOUNT : this.MOVE_AMOUNT;
        }
    }
    reverseDirection() { this.direction = this.direction > 0 ? this.speed : Math.abs(this.speed); }
    place() {
        this.state = this.STATES.STOPPED;
        let overlap = this.targetBlock.dimension[this.workingDimension] - Math.abs(this.position[this.workingPlane] - this.targetBlock.position[this.workingPlane]);
        let blocksToReturn = { plane: this.workingPlane, direction: this.direction };
        if (this.dimension[this.workingDimension] - overlap < 0.3) {
            overlap = this.dimension[this.workingDimension];
            blocksToReturn.bonus = true;
            this.position.x = this.targetBlock.position.x;
            this.position.z = this.targetBlock.position.z;
        }
        if (overlap > 0) {
            let choppedDimensions = { width: this.dimension.width, height: this.dimension.height, depth: this.dimension.depth };
            choppedDimensions[this.workingDimension] -= overlap;
            this.dimension[this.workingDimension] = overlap;
            let placedGeometry = new THREE.BoxGeometry(this.dimension.width, this.dimension.height, this.dimension.depth);
            placedGeometry.applyMatrix(new THREE.Matrix4().makeTranslation(this.dimension.width / 2, this.dimension.height / 2, this.dimension.depth / 2));
            let placedMesh = new THREE.Mesh(placedGeometry, this.material);
            let choppedGeometry = new THREE.BoxGeometry(choppedDimensions.width, choppedDimensions.height, choppedDimensions.depth);
            choppedGeometry.applyMatrix(new THREE.Matrix4().makeTranslation(choppedDimensions.width / 2, choppedDimensions.height / 2, choppedDimensions.depth / 2));
            let choppedMesh = new THREE.Mesh(choppedGeometry, this.material);
            let choppedPosition = { x: this.position.x, y: this.position.y, z: this.position.z };
            if (this.position[this.workingPlane] < this.targetBlock.position[this.workingPlane]) {
                this.position[this.workingPlane] = this.targetBlock.position[this.workingPlane];
            } else {
                choppedPosition[this.workingPlane] += overlap;
            }
            placedMesh.position.set(this.position.x, this.position.y, this.position.z);
            choppedMesh.position.set(choppedPosition.x, choppedPosition.y, choppedPosition.z);
            blocksToReturn.placed = placedMesh;
            if (!blocksToReturn.bonus) blocksToReturn.chopped = choppedMesh;
        } else {
            this.state = this.STATES.MISSED;
        }
        this.dimension[this.workingDimension] = overlap;
        return blocksToReturn;
    }
    tick() {
        if (this.state == this.STATES.ACTIVE) {
            let value = this.position[this.workingPlane];
            if (value > this.MOVE_AMOUNT || value < -this.MOVE_AMOUNT) this.reverseDirection();
            this.position[this.workingPlane] += this.direction;
            this.mesh.position[this.workingPlane] = this.position[this.workingPlane];
        }
    }
}

class Game {
    constructor() {
        this.STATES = { 'LOADING': 'loading', 'PLAYING': 'playing', 'READY': 'ready', 'ENDED': 'ended', 'RESETTING': 'resetting' };
        this.blocks = [];
        this.state = this.STATES.LOADING;
        this.stage = new Stage();
        this.mainContainer = document.getElementById('container');
        this.scoreContainer = document.getElementById('score');
        this.instructions = document.getElementById('instructions');
        this.newBlocks = new THREE.Group();
        this.placedBlocks = new THREE.Group();
        this.choppedBlocks = new THREE.Group();
        this.stage.add(this.newBlocks);
        this.stage.add(this.placedBlocks);
        this.stage.add(this.choppedBlocks);
        this.addBlock();
        this.tick();
        this.updateState(this.STATES.READY);
        document.addEventListener('keydown', e => { if (e.keyCode == 32) this.onAction(); });
        document.addEventListener('click', e => {
            if (isButton(e.target)) return;
            this.onAction();
        });
    }
    updateState(newState) {
        for (let key in this.STATES) this.mainContainer.classList.remove(this.STATES[key]);
        this.mainContainer.classList.add(newState);
        this.state = newState;
    }
    onAction() {
        switch (this.state) {
            case this.STATES.READY: this.startGame(); break;
            case this.STATES.PLAYING: this.placeBlock(); break;
            case this.STATES.ENDED: this.restartGame(); break;
        }
    }
    startGame() {
        if (this.state != this.STATES.PLAYING) {
            this.scoreContainer.innerHTML = '0';
            this.updateState(this.STATES.PLAYING);
            this.addBlock();
            const btn = document.getElementById("submit-score");
            const statusMsg = document.getElementById("status-message");
            if (btn) { btn.disabled = false; btn.innerText = "Submit Score"; btn.style.backgroundColor = ""; }
            if (statusMsg) { statusMsg.style.display = "none"; }

            // Start live session
            if (window.LiveLeaderboard) {
                window.LiveLeaderboard.startLiveSession('block_fall');
            }
        }
    }
    restartGame() {
        this.updateState(this.STATES.RESETTING);
        let oldBlocks = this.placedBlocks.children;
        let removeSpeed = 0.2;
        let delayAmount = 0.02;
        for (let i = 0; i < oldBlocks.length; i++) {
            if (typeof TweenLite !== 'undefined') {
                TweenLite.to(oldBlocks[i].scale, removeSpeed, { x: 0, y: 0, z: 0, delay: (oldBlocks.length - i) * delayAmount, ease: Power1.easeIn, onComplete: () => this.placedBlocks.remove(oldBlocks[i]) });
                TweenLite.to(oldBlocks[i].rotation, removeSpeed, { y: 0.5, delay: (oldBlocks.length - i) * delayAmount, ease: Power1.easeIn });
            }
        }
        let cameraMoveSpeed = removeSpeed * 2 + (oldBlocks.length * delayAmount);
        this.stage.setCamera(2, cameraMoveSpeed);
        let countdown = { value: this.blocks.length - 1 };
        if (typeof TweenLite !== 'undefined') {
            TweenLite.to(countdown, cameraMoveSpeed, { value: 0, onUpdate: () => { this.scoreContainer.innerHTML = String(Math.round(countdown.value)); } });
        }
        this.blocks = this.blocks.slice(0, 1);
        setTimeout(() => { this.startGame(); }, cameraMoveSpeed * 1000);
    }
    placeBlock() {
        let currentBlock = this.blocks[this.blocks.length - 1];
        let newBlocks = currentBlock.place();
        this.newBlocks.remove(currentBlock.mesh);
        if (newBlocks.placed) this.placedBlocks.add(newBlocks.placed);
        if (newBlocks.chopped) {
            this.choppedBlocks.add(newBlocks.chopped);
            let positionParams = { y: '-=30', ease: Power1.easeIn, onComplete: () => this.choppedBlocks.remove(newBlocks.chopped) };
            if (newBlocks.chopped.position[newBlocks.plane] > newBlocks.placed.position[newBlocks.plane]) {
                positionParams[newBlocks.plane] = '+=' + (40 * Math.abs(newBlocks.direction));
            } else {
                positionParams[newBlocks.plane] = '-=' + (40 * Math.abs(newBlocks.direction));
            }
            if (typeof TweenLite !== 'undefined') {
                TweenLite.to(newBlocks.chopped.position, 1, positionParams);
                TweenLite.to(newBlocks.chopped.rotation, 1, { delay: 0.05, x: Math.random() * 0.1, y: Math.random() * 0.1, z: Math.random() * 0.1 });
            }
        }
        this.addBlock();
    }
    addBlock() {
        let lastBlock = this.blocks[this.blocks.length - 1];
        if (lastBlock && lastBlock.state == lastBlock.STATES.MISSED) return this.endGame();

        const score = this.blocks.length - 1;
        this.scoreContainer.innerHTML = String(score);

        // Update live score
        if (window.LiveLeaderboard) {
            window.LiveLeaderboard.updateLiveScore('block_fall', score);
        }

        let newKidOnTheBlock = new Block(lastBlock);
        this.newBlocks.add(newKidOnTheBlock.mesh);
        this.blocks.push(newKidOnTheBlock);
        this.stage.setCamera(this.blocks.length * 2);
        if (this.blocks.length >= 5) this.instructions.classList.add('hide');
    }
    endGame() {
        const score = this.blocks.length - 1;
        const finalScoreDOM = document.getElementById('final-score');
        if (finalScoreDOM) finalScoreDOM.innerText = score.toString();
        this.updateState(this.STATES.ENDED);
    }
    tick() {
        this.blocks[this.blocks.length - 1].tick();
        this.stage.render();
        requestAnimationFrame(() => { this.tick(); });
    }
}

function isButton(el) {
    if (!el) return false;
    return el.tagName === 'BUTTON' || (el.closest && (el.closest('button') || el.closest('.back-to-dashboard')));
}

let game = new Game();

// Handle Score Submission
document.getElementById("submit-score")?.addEventListener("click", async (e) => {
    e.preventDefault();
    e.stopPropagation();

    const scoreText = document.getElementById("final-score").innerText;
    const score = parseInt(scoreText);
    const btn = document.getElementById("submit-score");
    const statusMsg = document.getElementById("status-message");

    console.log("Submitting score for Block Fall:", score);

    btn.disabled = true;
    btn.innerText = "Submitting...";

    try {
        const response = await fetch("/games/save-score", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
            },
            body: JSON.stringify({
                game_name: "block_fall",
                score: score,
                tournament_id: window.tournamentId || null
            })
        });

        const data = await response.json();
        if (data.success) {
            statusMsg.innerText = "Score saved successfully!";
            statusMsg.style.color = "#4CAF50";
            statusMsg.style.display = "block";
            btn.innerText = "Score Submitted";
            btn.style.backgroundColor = "#4CAF50";
        } else {
            throw new Error(data.message || "Failed to save score");
        }
    } catch (error) {
        console.error("Score submission error:", error);
        btn.disabled = false;
        btn.innerText = "Submit Score";
        statusMsg.innerText = "Error: " + error.message;
        statusMsg.style.color = "#F44336";
        statusMsg.style.display = "block";
    }
});

console.log("Block Fall JS Initialized Successfully");
