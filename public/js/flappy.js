const canvas = document.getElementById('canvas');
const ctx = canvas.getContext('2d');
const img = new Image();
img.src = "https://i.ibb.co/Q9yv5Jk/flappy-bird-set.png";

// general settings
let gamePlaying = false;
const gravity = .5;
const speed = 6.2;
const size = [51, 36];
const jump = -11.5;
const cTenth = (canvas.width / 10);

let index = 0,
    bestScore = 0,
    flight,
    flyHeight,
    currentScore = 0,
    lastFinalScore = 0,
    pipe;

// pipe settings
const pipeWidth = 78;
const pipeGap = 270;
const pipeLoc = () => (Math.random() * ((canvas.height - (pipeGap + pipeWidth)) - pipeWidth)) + pipeWidth;

const setup = () => {
    currentScore = 0;
    flight = jump;

    // set initial flyHeight (middle of screen - size of the bird)
    flyHeight = (canvas.height / 2) - (size[1] / 2);

    // setup first 3 pipes
    pipes = Array(3).fill().map((a, i) => [canvas.width + (i * (pipeGap + pipeWidth)), pipeLoc()]);
}

const render = () => {
    // make the pipe and bird moving 
    index++;

    // background first part 
    ctx.drawImage(img, 0, 0, canvas.width, canvas.height, -((index * (speed / 2)) % canvas.width) + canvas.width, 0, canvas.width, canvas.height);
    // background second part
    ctx.drawImage(img, 0, 0, canvas.width, canvas.height, -(index * (speed / 2)) % canvas.width, 0, canvas.width, canvas.height);

    // pipe display
    if (gamePlaying) {
        pipes.map(pipe => {
            // pipe moving
            pipe[0] -= speed;

            // top pipe
            ctx.drawImage(img, 432, 588 - pipe[1], pipeWidth, pipe[1], pipe[0], 0, pipeWidth, pipe[1]);
            // bottom pipe
            ctx.drawImage(img, 432 + pipeWidth, 108, pipeWidth, canvas.height - pipe[1] + pipeGap, pipe[0], pipe[1] + pipeGap, pipeWidth, canvas.height - pipe[1] + pipeGap);

            // give 1 point & create new pipe
            if (pipe[0] <= -pipeWidth) {
                currentScore++;
                // Update live score
                if (window.LiveLeaderboard) {
                    window.LiveLeaderboard.updateLiveScore('flappy_bird', currentScore);
                }
                // check if it's the best score
                bestScore = Math.max(bestScore, currentScore);

                // remove & create new pipe
                pipes = [...pipes.slice(1), [pipes[pipes.length - 1][0] + pipeGap + pipeWidth, pipeLoc()]];
            }

            // if hit the pipe, end
            if ([
                pipe[0] <= cTenth + size[0],
                pipe[0] + pipeWidth >= cTenth,
                pipe[1] > flyHeight || pipe[1] + pipeGap < flyHeight + size[1]
            ].every(elem => elem)) {
                gamePlaying = false;
                lastFinalScore = currentScore;
                showGameOver();
                setup();
            }
        })
    }
    // draw bird
    if (gamePlaying) {
        ctx.drawImage(img, 432, Math.floor((index % 9) / 3) * size[1], ...size, cTenth, flyHeight, ...size);
        flight += gravity;
        flyHeight = Math.min(flyHeight + flight, canvas.height - size[1]);
    } else {
        ctx.drawImage(img, 432, Math.floor((index % 9) / 3) * size[1], ...size, ((canvas.width / 2) - size[0] / 2), flyHeight, ...size);
        flyHeight = (canvas.height / 2) - (size[1] / 2);
        // text accueil
        ctx.fillText(`Best score : ${bestScore}`, 85, 245);
        ctx.fillText('Click to play', 90, 535);
        ctx.font = "bold 30px courier";
    }

    document.getElementById('bestScore').innerHTML = `Best : ${bestScore}`;
    document.getElementById('currentScore').innerHTML = `Current : ${currentScore}`;

    // tell the browser to perform anim
    window.requestAnimationFrame(render);
}

// launch setup
setup();
img.onload = render;

// start game
document.addEventListener('click', (e) => {
    // Don't start if we are clicking a button
    if (e.target.tagName === 'BUTTON' || e.target.closest('button') || e.target.closest('.back-to-dashboard')) {
        return;
    }

    if (!gamePlaying) {
        const overlay = document.getElementById('game-over-overlay');
        const btn = document.getElementById('submit-score');
        const statusMsg = document.getElementById('status-message');
        if (overlay) overlay.style.display = 'none';
        if (btn) {
            btn.disabled = false;
            btn.innerText = 'Submit Score';
        }
        if (statusMsg) statusMsg.style.display = 'none';

        // Start live session
        if (window.LiveLeaderboard) {
            window.LiveLeaderboard.startLiveSession('flappy_bird');
        }

        gamePlaying = true;
    }
});

window.onclick = (e) => {
    if (e.target.tagName === 'BUTTON' || e.target.closest('button')) return;
    flight = jump;
};

function showGameOver() {
    const overlay = document.getElementById('game-over-overlay');
    const finalScoreDOM = document.getElementById('final-score');
    if (overlay) {
        overlay.style.display = 'flex';
        if (finalScoreDOM) finalScoreDOM.innerText = lastFinalScore;
    }
}

document.getElementById("submit-score")?.addEventListener("click", async () => {
    const scoreText = document.getElementById("final-score").innerText;
    const score = parseInt(scoreText);
    const btn = document.getElementById("submit-score");
    const statusMsg = document.getElementById("status-message");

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
                game_name: "flappy_bird",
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
        } else {
            throw new Error(data.message || "Failed to save score");
        }
    } catch (error) {
        btn.disabled = false;
        btn.innerText = "Submit Score";
        statusMsg.innerText = "Error: " + error.message;
        statusMsg.style.color = "#F44336";
        statusMsg.style.display = "block";
    }
});