<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>FocusGrowth Mobile</title>
    <link rel="icon" type="image/png" href="logo.jpg">
    <style>
        :root {
            --primary: #f2a6b4; 
            --secondary: #fce4ec; 
            --danger: #ff8a80; 
            --break: #b2ebf2; 
            --dark: #8d6e63; 
            --cream: #fff9f0; 
            --card-bg: #ffffff;
            --text-muted: #a1887f;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Reset untuk Mobile */
        * { -webkit-tap-highlight-color: transparent; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--cream);
            color: var(--dark);
            margin: 0;
            padding: 15px;
            display: flex;
            justify-content: center;
            transition: background-color var(--transition);
        }

        .container {
            width: 100%;
            max-width: 500px; /* Lebar maksimal seukuran HP besar */
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 30px; /* Lebih bulat agar terlihat modern */
            box-shadow: 0 8px 20px rgba(242, 166, 180, 0.12);
            border: 1px solid var(--secondary);
            transition: var(--transition);
        }

        /* Header Styling */
        h2 { 
            color: var(--dark); 
            font-size: 1.2rem; 
            border-bottom: 3px solid var(--secondary); 
            padding-bottom: 10px; 
            margin: 0 0 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Jadwal List - Scrollable Horizontal jika terlalu panjang */
        #scheduleDisplay {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .day-box { 
            padding: 12px; 
            border-radius: 15px; 
            background: var(--cream); 
            border-left: 6px solid var(--primary); 
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .day-name { font-weight: bold; color: var(--primary); font-size: 0.9rem; }
        .subject-text { font-size: 0.85rem; color: var(--text-muted); text-align: right; max-width: 60%; }

        /* Timer Section */
        .focus-card { text-align: center; position: relative; }
        
        #tree-display { 
            font-size: 100px; 
            margin: 10px 0; 
            display: block;
        }

        .timer-display { 
            font-size: 4.5rem; /* Lebih besar di mobile */
            font-weight: 800; 
            color: var(--primary); 
            margin: 10px 0;
            font-variant-numeric: tabular-nums;
        }
        
        .mode-container { 
            display: inline-flex; 
            background: var(--cream); 
            padding: 5px; 
            border-radius: 20px; 
            margin-bottom: 20px;
        }

        .mode-btn { 
            padding: 10px 25px; 
            border-radius: 15px; 
            border: none; 
            cursor: pointer; 
            font-size: 0.9rem; 
            font-weight: bold; 
            background: transparent;
            color: var(--text-muted);
            transition: var(--transition); 
        }
        
        .mode-btn.active-study { background: var(--primary); color: white; box-shadow: 0 4px 10px rgba(242,166,180,0.3); }
        .mode-btn.active-break { background: var(--break); color: white; box-shadow: 0 4px 10px rgba(178,235,242,0.5); }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 20px; }
        .stat-card { 
            background: var(--secondary); 
            padding: 15px; 
            border-radius: 20px; 
            font-size: 0.8rem;
        }

        /* Buttons */
        .btn { 
            padding: 16px; /* Lebih besar untuk jempol */
            border: none; 
            border-radius: 20px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 1rem;
            transition: var(--transition); 
        }
        
        .btn:active { transform: scale(0.95); } /* Efek tekan */

        .btn-primary { background: var(--primary); color: white; width: 100%; box-shadow: 0 6px 20px rgba(242, 166, 180, 0.3); }
        .btn-outline { background: var(--secondary); color: var(--dark); margin-top: 10px; width: 100%; }

        /* To-Do List */
        .todo-input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        #todoInput { 
            flex: 1; 
            padding: 15px; 
            border-radius: 18px; 
            border: 2px solid var(--secondary); 
            background: var(--cream);
            outline: none;
            font-size: 1rem;
        }

        .todo-item { 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
            padding: 15px; 
            background: var(--cream);
            border-radius: 15px;
            margin-bottom: 10px;
        }

        /* Form Controls */
        input[type="number"] {
            font-size: 1rem;
            padding: 8px;
            border-radius: 10px;
            border: 2px solid var(--secondary);
            color: var(--dark);
            width: 70px;
            text-align: center;
        }

        /* Animasi masuk */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card { animation: fadeIn 0.5s ease out; }
    </style>
</head>
<body onload="loadAllData()">

<audio id="notifSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3"></audio>

<div class="container">
    <div class="card focus-card">
        <div class="mode-container">
            <button class="mode-btn active-study" id="studyBtn" onclick="setMode('study')">Study</button>
            <button class="mode-btn" id="breakBtn" onclick="setMode('break')">Break</button>
        </div>

        <div id="tree-display">🌱</div>
        <div class="timer-display" id="timer">25:00</div>
        
        <div id="customTimerArea" style="margin-bottom: 20px; font-size: 0.9rem; color: var(--text-muted);">
            Durasi: <input type="number" id="customMinutes" value="25" min="1" max="120"> menit
        </div>

        <button class="btn btn-primary" id="startBtn" onclick="startFocus()">Mulai Fokus</button>
        <button class="btn" id="stopBtn" style="display:none; background: var(--danger); color: white;" onclick="giveUp()">Menyerah</button>

        <div class="stats-grid">
            <div class="stat-card">Berhasil<span id="countSuccess" style="display:block; font-size: 1.4rem; font-weight: bold; margin-top:5px;">0</span></div>
            <div class="stat-card">Layu<span id="countFail" style="display:block; font-size: 1.4rem; font-weight: bold; color: var(--danger); margin-top:5px;">0</span></div>
        </div>
        <button class="btn btn-outline" style="font-size: 0.75rem; padding: 10px;" onclick="resetStats()">Reset Data</button>
    </div>

    <div class="card">
        <h2>📋 Target Hari Ini</h2>
        <div class="todo-input-group">
            <input type="text" id="todoInput" placeholder="Tugas baru...">
            <button class="btn btn-primary" style="width:auto; padding: 0 20px;" onclick="addTodo()">+</button>
        </div>
        <div id="todoList"></div>
    </div>

    <div class="card">
        <h2>📅 Jadwal</h2>
        <div id="scheduleDisplay">
            <div class="day-box"><span class="day-name">Senin</span><span class="subject-text" id="s-senin">-</span></div>
            <div class="day-box"><span class="day-name">Selasa</span><span class="subject-text" id="s-selasa">-</span></div>
            <div class="day-box"><span class="day-name">Rabu</span><span class="subject-text" id="s-rabu">-</span></div>
            <div class="day-box"><span class="day-name">Kamis</span><span class="subject-text" id="s-kamis">-</span></div>
            <div class="day-box"><span class="day-name">Jumat</span><span class="subject-text" id="s-jumat">-</span></div>
            <button class="btn btn-outline" onclick="toggleEdit()">Atur Jadwal</button>
        </div>
        
        <div id="editForm" style="display: none;">
            <select id="editDay" style="width: 100%; padding: 12px; border-radius: 15px; border: 2px solid var(--secondary); margin-bottom: 10px; font-size: 1rem;">
                <option value="senin">Senin</option><option value="selasa">Selasa</option>
                <option value="rabu">Rabu</option><option value="kamis">Kamis</option><option value="jumat">Jumat</option>
            </select>
            <textarea id="editSubjects" placeholder="Masukkan mata pelajaran..." style="width: 100%; height: 100px; border-radius: 15px; border: 2px solid var(--secondary); padding: 15px; font-size: 1rem;"></textarea>
            <button class="btn btn-primary" onclick="saveSchedule()" style="margin-top: 15px;">Simpan</button>
            <button class="btn btn-outline" onclick="toggleEdit()">Batal</button>
        </div>
    </div>
</div>

<script>
    /* Logika JavaScript tetap sama agar fungsi tidak berubah */
    let timerInterval;
    let timeLeft = 25 * 60;
    let currentMode = 'study';

    function loadAllData() {
        const days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];
        days.forEach(day => {
            const saved = localStorage.getItem('schedule-' + day);
            if(saved) document.getElementById('s-' + day).innerText = saved;
        });
        document.getElementById('countSuccess').innerText = localStorage.getItem('fg-success') || 0;
        document.getElementById('countFail').innerText = localStorage.getItem('fg-fail') || 0;
        const savedTodos = JSON.parse(localStorage.getItem('fg-todos')) || [];
        savedTodos.forEach(todo => createTodoElement(todo.text, todo.done));
    }

    function setMode(mode) {
        if(timerInterval) return;
        currentMode = mode;
        const sBtn = document.getElementById('studyBtn');
        const bBtn = document.getElementById('breakBtn');
        const input = document.getElementById('customMinutes');

        if(mode === 'study') {
            sBtn.classList.add('active-study');
            bBtn.classList.remove('active-break');
            document.getElementById('tree-display').innerText = "🌱";
            input.value = 25;
            document.documentElement.style.setProperty('--primary', '#f2a6b4');
        } else {
            bBtn.classList.add('active-break');
            sBtn.classList.remove('active-study');
            document.getElementById('tree-display').innerText = "☕";
            input.value = 5;
            document.documentElement.style.setProperty('--primary', '#b2ebf2');
        }
        updateTimeFromInput();
    }

    function updateTimeFromInput() {
        const mins = document.getElementById('customMinutes').value;
        timeLeft = mins * 60;
        updateTimerDisplay();
    }

    document.getElementById('customMinutes').addEventListener('input', updateTimeFromInput);

    function toggleEdit() {
        const d = document.getElementById('scheduleDisplay'), f = document.getElementById('editForm');
        d.style.display = (d.style.display === "none") ? "block" : "none";
        f.style.display = (f.style.display === "none") ? "block" : "none";
    }

    function saveSchedule() {
        const day = document.getElementById('editDay').value;
        const sub = document.getElementById('editSubjects').value;
        if(!sub) return;
        document.getElementById('s-' + day).innerText = sub;
        localStorage.setItem('schedule-' + day, sub);
        toggleEdit();
    }

    function addTodo() {
        const input = document.getElementById('todoInput');
        if(!input.value) return;
        createTodoElement(input.value, false);
        saveTodos();
        input.value = "";
    }

    function createTodoElement(text, isDone) {
        const div = document.createElement('div');
        div.className = 'todo-item' + (isDone ? ' done' : '');
        div.innerHTML = `<span>${text}</span><input type="checkbox" style="width:22px; height:22px;" ${isDone ? 'checked' : ''} onclick="toggleTodo(this)">`;
        document.getElementById('todoList').prepend(div);
    }

    function toggleTodo(cb) {
        cb.parentElement.classList.toggle('done');
        saveTodos();
    }

    function saveTodos() {
        const todos = [];
        document.querySelectorAll('.todo-item').forEach(item => {
            todos.push({ text: item.querySelector('span').innerText, done: item.querySelector('input').checked });
        });
        localStorage.setItem('fg-todos', JSON.stringify(todos));
    }

    function startFocus() {
        document.getElementById('customMinutes').disabled = true;
        document.getElementById('startBtn').style.display = 'none';
        document.getElementById('stopBtn').style.display = 'block';
        
        timerInterval = setInterval(() => {
            timeLeft--;
            updateTimerDisplay();
            if(timeLeft <= 0) finishSessi(true);
        }, 1000);
    }

    function updateTimerDisplay() {
        const m = Math.floor(timeLeft / 60), s = timeLeft % 60;
        document.getElementById('timer').innerText = `${m}:${s < 10 ? '0' : ''}${s}`;
    }

    function giveUp() {
        if(confirm("Yakin ingin menyerah?")) finishSessi(false);
    }

    function finishSessi(isSuccess) {
        clearInterval(timerInterval);
        timerInterval = null;
        document.getElementById('customMinutes').disabled = false;
        document.getElementById('notifSound').play();

        if(currentMode === 'study') {
            const key = isSuccess ? 'fg-success' : 'fg-fail';
            const current = parseInt(localStorage.getItem(key) || 0) + 1;
            localStorage.setItem(key, current);
            document.getElementById(isSuccess ? 'countSuccess' : 'countFail').innerText = current;
            document.getElementById('tree-display').innerText = isSuccess ? "🌳" : "🥀";
        }
        
        updateTimeFromInput();
        document.getElementById('startBtn').style.display = 'block';
        document.getElementById('stopBtn').style.display = 'none';
    }

    function resetStats() {
        if(confirm("Hapus semua statistik?")) {
            localStorage.clear();
            location.reload();
        }
    }
</script>
</body>
</html>