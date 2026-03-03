function getTabParam() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('tab');
}

export async function updateLeaderboard(gameName, elementId) {
    try {
        const tab = getTabParam();
        const url = `/leaderboard/live?game=${gameName}${tab ? `&tab=${tab}` : ''}`;
        const response = await fetch(url);
        const data = await response.json();
        const list = document.getElementById(elementId);
        if (!list) return;

        if (data.length === 0) {
            list.innerHTML = '<li><span class="name">No active players</span></li>';
            return;
        }

        list.innerHTML = data.map((item, index) => {
            const isMe = window.currentUserId == item.user_id;
            return `
                <li style="${isMe ? 'background: rgba(0, 122, 255, 0.2); border-left: 3px solid #007AFF;' : ''}">
                    <span class="rank">#${index + 1}</span>
                    <span class="name">${item.name} ${isMe ? '(You)' : ''}</span>
                    <span class="score">${item.score}</span>
                </li>
            `;
        }).join('');
    } catch (error) {
        console.error('Error fetching live leaderboard:', error);
    }
}

export async function startLiveSession(gameName) {
    try {
        const tab = getTabParam();
        const url = `/games/start-live${tab ? `?tab=${tab}` : ''}`;
        await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ game_name: gameName })
        });
    } catch (error) {
        console.error('Error starting live session:', error);
    }
}

let lastUpdate = 0;
export async function updateLiveScore(gameName, score) {
    const now = Date.now();
    // Only update every 500ms to avoid overloading the server during high-speed moves
    if (now - lastUpdate < 500) return;
    lastUpdate = now;

    try {
        const tab = getTabParam();
        const url = `/games/update-live${tab ? `?tab=${tab}` : ''}`;
        await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ game_name: gameName, score: score })
        });
    } catch (error) {
        console.error('Error updating live score:', error);
    }
}

// Expose to window for non-module scripts
window.LiveLeaderboard = { updateLeaderboard, startLiveSession, updateLiveScore };
