<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DollarBet Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
      display: flex;
      color: #333;
    }

    .sidebar {
      width: 200px;
      background-color: #ffffff;
      color: #333;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding: 20px 10px;
      border-right: 1px solid #ddd;
      transition: width 0.3s;
      overflow: hidden;
    }

    .sidebar.collapsed {
      width: 60px;
    }

    .sidebar .logo {
      font-size: 22px;
      font-weight: bold;
      color: #007bff;
      margin-bottom: 30px;
      cursor: pointer;
      white-space: nowrap;
      padding-left: 10px;
    }

    .sidebar ul {
      list-style: none;
    }

    .sidebar ul li {
      padding: 12px 10px;
      margin-bottom: 10px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 10px;
      border-radius: 5px;
    }

    .sidebar ul li i {
      width: 20px;
      text-align: center;
    }

    .sidebar ul li:hover {
      background-color: #f0f0f0;
    }

    .sidebar.collapsed ul li span {
      display: none;
    }

    .main-wrapper {
      margin-left: 200px;
      flex: 1;
      display: flex;
      flex-direction: column;
      transition: margin-left 0.3s;
    }

    .main-wrapper.collapsed {
      margin-left: 60px;
    }

    header {
      background-color: #007bff;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 20px;
      flex-wrap: wrap;
    }

    .top-right {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .top-right select,
    .top-right button {
      padding: 6px 10px;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }

    .top-right button {
      background-color: #28a745;
      color: white;
    }

    nav {
      background-color: #e9f0ff;
      color: #007bff;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      padding: 10px 0;
    }

    nav a {
      margin: 0 15px;
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
      display: flex;
      align-items: center;
      gap: 5px;
      cursor: pointer;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .container {
      display: flex;
      padding: 20px;
      gap: 20px;
      flex-wrap: wrap;
    }

    .main {
      flex: 3;
      min-width: 300px;
    }

    .right-panel {
      flex: 1;
      background-color: white;
      padding: 20px;
      border-radius: 8px;
      min-width: 280px;
      border: 1px solid #ddd;
    }

    .boosted {
      background-color: white;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #ddd;
    }

    .boosted h3 {
      margin-bottom: 15px;
      color: #007bff;
    }

    .match {
      border-top: 1px solid #ccc;
      padding: 15px 0;
    }

    .match h4 {
      margin: 5px 0;
    }

    .odds {
      display: flex;
      gap: 10px;
      margin-top: 10px;
    }

    .odds button {
      flex: 1;
      padding: 10px;
      border: 1px solid #007bff;
      background-color: #e6f0ff;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s;
      border-radius: 4px;
    }

    .odds button:hover {
      background-color: #cce5ff;
    }

    .odds button.selected {
      background-color: #007bff;
      color: white;
    }

    .betslip-input {
      display: flex;
      flex-direction: column;
      margin-top: 10px;
    }

    .betslip-input input {
      padding: 10px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .betslip-input button {
      padding: 10px;
      background-color: #007bff;
      border: none;
      font-weight: bold;
      color: white;
      cursor: pointer;
      border-radius: 4px;
    }

    .betslip-list {
      margin-top: 20px;
    }

    .betslip-item {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #ddd;
    }

    .betslip-item button {
      background: #dc3545;
      padding: 5px 10px;
      border: none;
      color: white;
      border-radius: 4px;
      cursor: pointer;
    }

    .betslip-empty {
      margin-top: 30px;
      text-align: center;
    }

    .betslip-empty button {
      margin-top: 10px;
      background-color: #28a745;
      border: none;
      padding: 8px 16px;
      cursor: pointer;
      font-weight: bold;
      color: white;
      border-radius: 4px;
    }

    .modal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.6);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .modal-content {
      background: white;
      padding: 30px;
      border-radius: 8px;
      width: 90%;
      max-width: 400px;
    }

    .modal-content h2 {
      margin-bottom: 20px;
      color: #007bff;
    }

    .modal-content .form-group {
      margin-bottom: 15px;
    }

    .modal-content input, .modal-content button {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
    }

    .modal-content button {
      background-color: #007bff;
      color: white;
      border: none;
    }

    .modal-content .close {
      margin-top: 15px;
      display: inline-block;
      background-color: #dc3545;
    }

    .error {
      color: #dc3545;
      font-size: 14px;
      margin-top: 5px;
    }

    .aviator-game {
      background-color: white;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #ddd;
      text-align: center;
      display: none;
    }

    .aviator-game h3 {
      color: #007bff;
      margin-bottom: 20px;
    }

    #oddsDisplay {
      font-size: 24px;
      font-weight: bold;
      color: #28a745;
      margin: 20px 0;
    }

    .aviator-controls {
      display: flex;
      flex-direction: column;
      gap: 10px;
      max-width: 300px;
      margin: 0 auto;
    }

    .aviator-controls input {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .aviator-controls button {
      padding: 10px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .aviator-controls button:disabled {
      background-color: #ccc;
      cursor: not-allowed;
    }

    #aviatorMessage {
      margin-top: 20px;
      background-color: #1a1a1a;
      color: #ff4040;
      padding: 10px;
      border-radius: 5px;
      font-size: 18px;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      display: none;
    }

    #aviatorMessage.show {
      display: flex;
    }

    #crashHistory {
      margin-top: 20px;
      color: #333;
    }

    #crashHistory ul {
      list-style-type: none;
      padding: 0;
    }

    #crashHistory ul li {
      margin: 5px 0;
    }

    .my-bets {
      background-color: white;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #ddd;
      display: none;
    }

    .my-bets h3 {
      color: #007bff;
      margin-bottom: 20px;
    }

    .bet-item {
      padding: 10px 0;
      border-bottom: 1px solid #ddd;
    }

    .bet-item button {
      background: #28a745;
      padding: 5px 10px;
      border: none;
      color: white;
      border-radius: 4px;
      cursor: pointer;
    }

    .bet-item button:disabled {
      background: #ccc;
      cursor: not-allowed;
    }

    @media (max-width: 768px) {
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        border-bottom: 1px solid #ddd;
      }

      .main-wrapper {
        margin-left: 0;
      }

      .container {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="modal" id="loginModal">
    <div class="modal-content">
      <h2 id="modalTitle">Login</h2>
      <div style="display: flex; gap: 10px; margin-bottom: 20px;">
        <button onclick="switchModalTab('login')">Login</button>
        <button onclick="switchModalTab('register')">Register</button>
      </div>

      <div id="loginForm" class="modal-tab">
        <div class="form-group">
          <label>Username</label>
          <input type="text" id="loginUsername" placeholder="Enter username">
          <div class="error" id="loginUsernameError"></div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" id="loginPassword" placeholder="Enter password">
          <div class="error" id="loginPasswordError"></div>
        </div>
        <button onclick="handleLogin()">Login</button>
      </div>

      <div id="registerForm" class="modal-tab" style="display:none;">
        <div class="form-group">
          <label>Username</label>
          <input type="text" id="registerUsername" placeholder="Enter username">
          <div class="error" id="registerUsernameError"></div>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="registerEmail" placeholder="Enter email">
          <div class="error" id="registerEmailError"></div>
        </div>
        <div class="form-group">
          <label>Mobile Number</label>
          <input type="text" id="registerMobile" placeholder="e.g., 078xxxxxxx">
          <div class="error" id="registerMobileError"></div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" id="registerPassword" placeholder="Create password">
          <div class="error" id="registerPasswordError"></div>
        </div>
        <button onclick="handleRegister()">Register</button>
      </div>

      <button class="close" onclick="closeModal('loginModal')">Close</button>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <div class="logo" id="toggleSidebar"><i class="fas fa-bars"></i> <span>DollarBet</span></div>
    <ul>
      <li onclick="showSection('home')"><i class="fas fa-home"></i> <span data-i18n="home">Home</span></li>
      <li><i class="fas fa-tv"></i> <span data-i18n="live">Live Now</span></li>
      <li><i class="fas fa-futbol"></i> <span data-i18n="sports">Sports</span></li>
      <li><i class="fas fa-gamepad"></i> <span data-i18n="virtual">Virtual Games</span></li>
      <li onclick="showSection('aviator')"><i class="fas fa-plane-departure"></i> <span>Aviator</span></li>
      <li onclick="showSection('mybets')"><i class="fas fa-ticket-alt"></i> <span data-i18n="mybets">My Bets</span></li>
      <li><i class="fas fa-question-circle"></i> <span data-i18n="help">Help</span></li>
      <li><i class="fas fa-cog"></i> <span data-i18n="settings">Settings</span></li>
    </ul>
  </div>

  <div class="main-wrapper" id="mainWrapper">
    <header>
      <div><h2 data-i18n="welcome">Welcome to reach on your wishes</h2></div>
      <div class="top-right">
        <span id="balance" style="display:none;">0.00 RWF</span>
        <button id="openDeposit" data-i18n="deposit">DEPOSIT</button>
        <button id="openWithdraw" data-i18n="withdraw">WITHDRAW</button>
        <button id="logout" style="display:none;" onclick="handleLogout()">LOGOUT</button>
        <button id="openLogin" onclick="openLoginModal()">LOGIN</button>
        <select id="langSelector">
          <option value="en">EN</option>
          <option value="fr">FR</option>
          <option value="rw">RW</option>
        </select>
      </div>
    </header>

    <nav>
      <a onclick="showSection('home')"><i class="fas fa-trophy"></i> <span data-i18n="sports">Sports</span></a>
      <a href="Live Now.php"><i class="fas fa-tv"></i> <span data-i18n="live">Live Now</span></a>
      <a href="casino.php"><i class="fas fa-dice"></i> Casino</a>
      <a href="Virtual Games.php"><i class="fas fa-gamepad"></i> Virtuals</a>
      <a onclick="showSection('aviator')"><i class="fas fa-plane"></i> Aviator</a>
      <a onclick="showSection('mybets')"><i class="fas fa-ticket-alt"></i> <span data-i18n="mybets">My Bets</span></a>
    </nav>

    <div class="container">
      <div class="main">
        <div class="boosted" id="homeSection">
          <h3><i class="fas fa-arrow-up"></i> <span data-i18n="boosted">Boosted</span></h3>
          <div class="match" data-match="Fc Barcelon vs Real Madrid">
            <p><strong>6:15 PM Sun 11/05</strong></p>
            <h4>Fc Barcelon vs Real Madrid</h4>
            <p>Football / Spain / LaLiga</p>
            <div class="odds">
              <button data-team="Barcelon">5.00</button>
              <button data-team="Draw">5.00</button>
              <button data-team="Madrid">1.63</button>
            </div>
          </div>
          <div class="match" data-match="Liverpool vs Arsenal">
            <p><strong>5:30 PM Sun 11/05</strong></p>
            <h4>Liverpool vs Arsenal</h4>
            <p>Football / England / Premier League</p>
            <div class="odds">
              <button data-team="Liverpool">2.10</button>
              <button data-team="Draw">3.30</button>
              <button data-team="Arsenal">2.90</button>
            </div>
          </div>
        </div>
        <div class="aviator-game" id="aviatorSection">
          <h3>Aviator Game</h3>
          <div id="oddsDisplay">1.00x</div>
          <div class="aviator-controls">
            <input type="number" id="aviatorStake" placeholder="Enter stake (RWF)" min="1">
            <div class="error" id="aviatorStakeError"></div>
            <button id="startAviator" onclick="startAviatorGame()">Start Game</button>
            <button id="cashoutAviator" onclick="cashoutAviator()" disabled>Cash Out</button>
          </div>
          <div id="aviatorMessage">
            <i class="fas fa-star" style="color: #ff4040;"></i> Crashed at 1.00x!
          </div>
          <div id="crashHistory">
            <h4>Crash History</h4>
            <ul id="crashHistoryList"></ul>
          </div>
        </div>
        <div class="my-bets" id="myBetsSection">
          <h3><i class="fas fa-ticket-alt"></i> <span data-i18n="mybets">My Bets</span></h3>
          <div id="myBetsList"></div>
          <div id="noBetsMessage" style="text-align: center; display: none;">
            <p>No bets placed yet.</p>
          </div>
        </div>
      </div>

      <div class="right-panel">
        <h4 data-i18n="booking">Booking Code</h4>
        <div class="betslip-input">
          <input type="text" placeholder="Enter booking code">
          <button data-i18n="load">LOAD BETSLIP</button>
        </div>
        <div class="betslip-list" id="betslipList"></div>
        <div id="totalOdds" style="margin-top: 10px; font-weight: bold;"></div>
        <div class="betslip-input" id="stakeInput" style="display: none;">
          <input type="number" id="betStake" placeholder="Enter stake (RWF)" min="1">
          <div class="error" id="betStakeError"></div>
        </div>
        <button id="placeBet" style="display:none; margin-top: 10px; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;" disabled onclick="placeBet()">Place Bet</button>
        <div class="betslip-empty" id="emptyBetslip">
          <p><strong data-i18n="empty">Betslip is empty</strong></p>
          <img src="https://cdn-icons-png.flaticon.com/512/3555/3555396.png" alt="empty" width="100">
          <p><button data-i18n="learn">LEARN HOW TO BET</button></p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal" id="depositModal">
    <div class="modal-content">
      <h2>Deposit Funds</h2>
      <div class="form-group">
        <label>Amount (RWF)</label>
        <input type="number" id="depositAmount" min="0" max="1000000" placeholder="Enter amount (0-1,000,000)">
        <div class="error" id="depositAmountError"></div>
      </div>
      <div class="form-group">
        <label>Payment Method</label>
        <input type="text" id="paymentMethod" placeholder="e.g., Mobile Money, Visa">
        <div class="error" id="paymentMethodError"></div>
      </div>
      <button onclick="handleDeposit()">Deposit</button>
      <button class="close" onclick="closeModal('depositModal')">Close</button>
    </div>
  </div>

  <div class="modal" id="withdrawModal">
    <div class="modal-content">
      <h2>Withdraw Funds</h2>
      <div class="form-group">
        <label>Amount (RWF)</label>
        <input type="number" id="withdrawAmount" min="100" placeholder="Enter amount (100 or more)">
        <div class="error" id="withdrawError"></div>
      </div>
      <div class="form-group">
        <label>Mobile Number</label>
        <input type="text" id="withdrawMobile" placeholder="e.g., 078xxxxxxx">
        <div class="error" id="withdrawMobileError"></div>
      </div>
      <button onclick="handleWithdraw()">Withdraw</button>
      <button class="close" onclick="closeModal('withdrawModal')">Close</button>
    </div>
  </div>

  <script>
    const toggleBtn = document.getElementById("toggleSidebar");
    const sidebar = document.getElementById("sidebar");
    const mainWrapper = document.getElementById("mainWrapper");
    const betslipList = document.getElementById("betslipList");
    const emptyBetslip = document.getElementById("emptyBetslip");
    const totalOddsDisplay = document.getElementById("totalOdds");
    const placeBetBtn = document.getElementById("placeBet");
    const balanceDisplay = document.getElementById("balance");
    let bets = [];
    let placedBets = [];
    let balance = 0.00;
    let betStake = 0;
    let hasStakeAttempted = false;
    let aviatorInterval = null;
    let currentOdds = 1.00;
    let crashOdds = 0;
    let isGameRunning = false;
    let stakeAmount = 0;
    let crashHistory = [];
    let userId = localStorage.getItem("userId");

    function generateUserId() {
      return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
        const r = Math.random() * 16 | 0, v = c === 'x' ? r : (r & 0x3 | 0x8);
        return v.toString(16);
      });
    }

    function initUI() {
      const isLoggedIn = localStorage.getItem("isLoggedIn") === "true";
      userId = localStorage.getItem("userId");
      if (isLoggedIn && userId) {
        balance = parseFloat(localStorage.getItem(`balance_${userId}`)) || 0.00;
        bets = JSON.parse(localStorage.getItem(`bets_${userId}`)) || [];
        placedBets = JSON.parse(localStorage.getItem(`placedBets_${userId}`)) || [];
        crashHistory = JSON.parse(localStorage.getItem(`crashHistory_${userId}`)) || [];
      } else {
        balance = 0.00;
        bets = [];
        placedBets = [];
        crashHistory = [];
      }
      balanceDisplay.style.display = isLoggedIn ? "inline" : "none";
      document.getElementById("openLogin").style.display = isLoggedIn ? "none" : "block";
      document.getElementById("logout").style.display = isLoggedIn ? "block" : "none";
      document.getElementById("openDeposit").style.display = isLoggedIn ? "block" : "none";
      document.getElementById("openWithdraw").style.display = isLoggedIn ? "block" : "none";
      if (isLoggedIn) balanceDisplay.textContent = balance.toFixed(2) + " RWF";
      showSection("home");
      updateBetslip();
      updateMyBets();
      updateCrashHistory();
    }

    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("collapsed");
      mainWrapper.classList.toggle("collapsed");
    });

    function showSection(section) {
      document.getElementById("homeSection").style.display = section === "home" ? "block" : "none";
      document.getElementById("aviatorSection").style.display = section === "aviator" ? "block" : "none";
      document.getElementById("myBetsSection").style.display = section === "mybets" ? "block" : "none";
      if (section === "aviator" && !isGameRunning) {
        resetAviatorGame();
      }
      if (section === "mybets") {
        updateMyBets();
      }
    }

    document.querySelectorAll(".match").forEach(match => {
      const buttons = match.querySelectorAll(".odds button");
      buttons.forEach(btn => {
        btn.addEventListener("click", () => {
          const isLoggedIn = localStorage.getItem("isLoggedIn") === "true";
          if (!isLoggedIn) {
            openLoginModal();
            return;
          }
          const team = btn.getAttribute("data-team");
          const matchName = match.getAttribute("data-match");
          const odd = parseFloat(btn.textContent);
          buttons.forEach(b => b.classList.remove("selected"));
          btn.classList.add("selected");
          const existingBetIndex = bets.findIndex(b => b.match === matchName);
          if (existingBetIndex >= 0) {
            bets[existingBetIndex] = { match: matchName, team, odd };
          } else {
            bets.push({ match: matchName, team, odd });
          }
          if (userId) {
            localStorage.setItem(`bets_${userId}`, JSON.stringify(bets));
          }
          updateBetslip();
        });
      });
    });

    function updateBetslip() {
      betslipList.innerHTML = "";
      const stakeInput = document.getElementById("stakeInput");
      const betStakeInput = document.getElementById("betStake");
      const betStakeError = document.getElementById("betStakeError");

      if (bets.length === 0) {
        emptyBetslip.style.display = "block";
        totalOddsDisplay.style.display = "none";
        stakeInput.style.display = "none";
        placeBetBtn.style.display = "none";
        placeBetBtn.disabled = true;
        return;
      }

      emptyBetslip.style.display = "none";
      totalOddsDisplay.style.display = "block";
      stakeInput.style.display = "block";
      placeBetBtn.style.display = "block";

      bets.forEach((bet, index) => {
        const betItem = document.createElement("div");
        betItem.className = "betslip-item";
        betItem.innerHTML = `
          <span>${bet.match} - ${bet.team}: ${bet.odd.toFixed(2)}</span>
          <button onclick="removeBet(${index})">Remove</button>
        `;
        betslipList.appendChild(betItem);
      });

      const totalOdds = bets.reduce((acc, bet) => acc * bet.odd, 1);
      totalOddsDisplay.textContent = `Total Odds: ${totalOdds.toFixed(2)}`;

      betStakeInput.value = "";
      betStake = 0;
      hasStakeAttempted = false;
      betStakeError.textContent = "";
      placeBetBtn.disabled = true;
    }

    document.getElementById("betStake").addEventListener("input", () => {
      const betStakeInput = document.getElementById("betStake");
      const betStakeError = document.getElementById("betStakeError");
      betStake = parseFloat(betStakeInput.value);
      hasStakeAttempted = true;

      betStakeError.textContent = "";
      placeBetBtn.disabled = true;

      if (isNaN(betStake) || betStake < 1) {
        betStakeError.textContent = "Stake must be at least 1 RWF";
        return;
      }

      if (hasStakeAttempted && betStake > balance) {
        betStakeError.textContent = "Stake cannot exceed balance";
        return;
      }

      placeBetBtn.disabled = false;
    });

    function removeBet(index) {
      bets.splice(index, 1);
      if (userId) {
        localStorage.setItem(`bets_${userId}`, JSON.stringify(bets));
      }
      updateBetslip();
      document.querySelectorAll(".match").forEach(match => {
        const matchName = match.getAttribute("data-match");
        if (!bets.some(b => b.match === matchName)) {
          match.querySelectorAll(".odds button").forEach(btn => btn.classList.remove("selected"));
        }
      });
    }

    function placeBet() {
      if (!bets.length || betStake < 1 || betStake > balance) {
        document.getElementById("betStakeError").textContent = "Invalid stake or no bets selected";
        return;
      }

      balance -= betStake;
      const totalOdds = bets.reduce((acc, bet) => acc * bet.odd, 1);
      const betId = generateUserId();
      const placedBet = {
        id: betId,
        bets: [...bets],
        stake: betStake,
        totalOdds: totalOdds,
        status: "Active",
        timestamp: new Date().toISOString()
      };
      placedBets.push(placedBet);

      if (userId) {
        localStorage.setItem(`balance_${userId}`, balance);
        localStorage.setItem(`placedBets_${userId}`, JSON.stringify(placedBets));
      }
      balanceDisplay.textContent = balance.toFixed(2) + " RWF";

      alert(`Bet placed successfully! Stake: ${betStake.toFixed(2)} RWF, Total Odds: ${totalOdds.toFixed(2)}`);

      bets = [];
      betStake = 0;
      hasStakeAttempted = false;
      if (userId) {
        localStorage.setItem(`bets_${userId}`, JSON.stringify(bets));
      }
      document.getElementById("betStake").value = "";
      updateBetslip();
      updateMyBets();
      showSection("mybets"); // Show My Bets section after placing bet
      document.querySelectorAll(".odds button").forEach(btn => btn.classList.remove("selected"));
    }

    function cashOutBet(betId) {
      const bet = placedBets.find(b => b.id === betId);
      if (!bet || bet.status !== "Active") return;

      const potentialPayout = bet.stake * bet.totalOdds;
      const cashOutAmount = potentialPayout * 0.7; // 70% of potential payout
      balance += cashOutAmount;
      bet.status = "Cashed Out";

      if (userId) {
        localStorage.setItem(`balance_${userId}`, balance);
        localStorage.setItem(`placedBets_${userId}`, JSON.stringify(placedBets));
      }
      balanceDisplay.textContent = balance.toFixed(2) + " RWF";

      alert(`Cashed out successfully! Received ${cashOutAmount.toFixed(2)} RWF`);
      updateMyBets();
    }

    function updateMyBets() {
      const myBetsList = document.getElementById("myBetsList");
      const noBetsMessage = document.getElementById("noBetsMessage");
      myBetsList.innerHTML = "";

      if (placedBets.length === 0) {
        noBetsMessage.style.display = "block";
        return;
      }

      noBetsMessage.style.display = "none";
      placedBets.forEach(bet => {
        const betItem = document.createElement("div");
        betItem.className = "bet-item";
        const betDetails = bet.bets.map(b => `${b.match} - ${b.team}: ${b.odd.toFixed(2)}`).join(", ");
        const timestamp = new Date(bet.timestamp).toLocaleString();
        betItem.innerHTML = `
          <p><strong>Bet ID:</strong> ${bet.id.slice(0, 8)}</p>
          <p><strong>Bets:</strong> ${betDetails}</p>
          <p><strong>Stake:</strong> ${bet.stake.toFixed(2)} RWF</p>
          <p><strong>Total Odds:</strong> ${bet.totalOdds.toFixed(2)}</p>
          <p><strong>Status:</strong> ${bet.status}</p>
          <p><strong>Placed:</strong> ${timestamp}</p>
          <button onclick="cashOutBet('${bet.id}')" ${bet.status !== "Active" ? "disabled" : ""}>Cash Out</button>
        `;
        myBetsList.appendChild(betItem);
      });
    }

    function openLoginModal() {
      document.getElementById("loginModal").style.display = "flex";
      switchModalTab("login");
    }

    function closeModal(modalId) {
      document.getElementById(modalId).style.display = "none";
      clearErrors();
    }

    function clearErrors() {
      document.querySelectorAll(".error").forEach(el => el.textContent = "");
    }

    function switchModalTab(tabName) {
      document.querySelectorAll(".modal-tab").forEach(tab => tab.style.display = "none");
      document.getElementById(tabName + "Form").style.display = "block";
      document.getElementById("modalTitle").textContent = tabName === "login" ? "Login" : "Register";
      clearErrors();
    }

    function handleLogin() {
      const username = document.getElementById("loginUsername").value.trim();
      const password = document.getElementById("loginPassword").value.trim();
      let valid = true;
      clearErrors();

      if (!username) {
        document.getElementById("loginUsernameError").textContent = "Username is required";
        valid = false;
      }
      if (!password) {
        document.getElementById("loginPasswordError").textContent = "Password is required";
        valid = false;
      }

      if (valid) {
        const users = JSON.parse(localStorage.getItem("users")) || {};
        const user = Object.values(users).find(u => u.username === username && u.password === password);
        if (!user) {
          document.getElementById("loginUsernameError").textContent = "Invalid username or password";
          return;
        }

        localStorage.setItem("isLoggedIn", "true");
        userId = user.userId;
        localStorage.setItem("userId", userId);
        localStorage.setItem("mobileNumber", user.mobile);
        closeModal("loginModal");
        initUI();
      }
    }

    function handleRegister() {
      const username = document.getElementById("registerUsername").value.trim();
      const email = document.getElementById("registerEmail").value.trim();
      const mobile = document.getElementById("registerMobile").value.trim();
      const password = document.getElementById("registerPassword").value.trim();
      let valid = true;
      clearErrors();

      if (!username) {
        document.getElementById("registerUsernameError").textContent = "Username is required";
        valid = false;
      }
      if (!email) {
        document.getElementById("registerEmailError").textContent = "Email is required";
        valid = false;
      }
      if (!mobile || !/^07[0-9]{8}$/.test(mobile)) {
        document.getElementById("registerMobileError").textContent = "Valid mobile number (e.g., 078xxxxxxx) is required";
        valid = false;
      }
      if (!password) {
        document.getElementById("registerPasswordError").textContent = "Password is required";
        valid = false;
      }

      if (valid) {
        const users = JSON.parse(localStorage.getItem("users")) || {};
        if (Object.values(users).some(u => u.username === username)) {
          document.getElementById("registerUsernameError").textContent = "Username already exists";
          return;
        }

        userId = generateUserId();
        users[userId] = { userId, username, email, mobile, password };
        localStorage.setItem("users", JSON.stringify(users));
        localStorage.setItem("userId", userId);
        localStorage.setItem("isLoggedIn", "true");
        localStorage.setItem("mobileNumber", mobile);
        localStorage.setItem(`balance_${userId}`, "0.00");
        localStorage.setItem(`bets_${userId}`, JSON.stringify([]));
        localStorage.setItem(`placedBets_${userId}`, JSON.stringify([]));
        localStorage.setItem(`crashHistory_${userId}`, JSON.stringify([]));
        closeModal("loginModal");
        initUI();
      }
    }

    function handleLogout() {
      localStorage.removeItem("isLoggedIn");
      localStorage.removeItem("userId");
      localStorage.removeItem("mobileNumber");
      userId = null;
      bets = [];
      placedBets = [];
      balance = 0.00;
      updateBetslip();
      updateMyBets();
      initUI();
      window.location.href = "home.php"; // Redirect to home.php
    }

    function handleDeposit() {
      const amount = parseFloat(document.getElementById("depositAmount").value);
      const paymentMethod = document.getElementById("paymentMethod").value.trim();
      let valid = true;
      clearErrors();

      if (isNaN(amount) || amount < 0 || amount > 1000000) {
        document.getElementById("depositAmountError").textContent = "Amount must be between 0 and 1,000,000 RWF";
        valid = false;
      }
      if (!paymentMethod) {
        document.getElementById("paymentMethodError").textContent = "Payment method is required";
        valid = false;
      }
      if (valid) {
        balance += amount;
        if (userId) {
          localStorage.setItem(`balance_${userId}`, balance);
        }
        balanceDisplay.textContent = balance.toFixed(2) + " RWF";
        closeModal("depositModal");
        alert(`Deposited ${amount.toFixed(2)} RWF`);
      }
    }

    function handleWithdraw() {
      const amount = parseFloat(document.getElementById("withdrawAmount").value);
      const mobile = document.getElementById("withdrawMobile").value.trim();
      const storedMobile = localStorage.getItem("mobileNumber");
      let valid = true;
      clearErrors();

      if (isNaN(amount) || amount < 100) {
        document.getElementById("withdrawError").textContent = "Amount must be 100 RWF or more";
        valid = false;
      }
      if (amount > balance) {
        document.getElementById("withdrawError").textContent = "Insufficient balance";
        valid = false;
      }
      if (!mobile || mobile !== storedMobile) {
        document.getElementById("withdrawMobileError").textContent = "Mobile number must match registered number";
        valid = false;
      }
      if (valid) {
        balance -= amount;
        if (userId) {
          localStorage.setItem(`balance_${userId}`, balance);
        }
        balanceDisplay.textContent = balance.toFixed(2) + " RWF";
        closeModal("withdrawModal");
        alert(`Withdrawn ${amount.toFixed(2)} RWF`);
      }
    }

    function resetAviatorGame() {
      currentOdds = 1.00;
      isGameRunning = false;
      stakeAmount = 0;
      document.getElementById("oddsDisplay").textContent = "1.00x";
      document.getElementById("aviatorMessage").classList.remove("show");
      document.getElementById("aviatorMessage").innerHTML = '<i class="fas fa-star" style="color: #ff4040;"></i> Crashed at 1.00x!';
      document.getElementById("startAviator").disabled = false;
      document.getElementById("cashoutAviator").disabled = true;
      document.getElementById("aviatorStake").value = "";
      clearErrors();
    }

    function startAviatorGame() {
      const isLoggedIn = localStorage.getItem("isLoggedIn") === "true";
      if (!isLoggedIn) {
        openLoginModal();
        return;
      }
      const stake = parseFloat(document.getElementById("aviatorStake").value);
      clearErrors();
      if (isNaN(stake) || stake < 1) {
        document.getElementById("aviatorStakeError").textContent = "Stake must be at least 1 RWF";
        return;
      }
      if (hasStakeAttempted && stake > balance) {
        document.getElementById("aviatorStakeError").textContent = "Stake cannot exceed balance";
        return;
      }
      stakeAmount = stake;
      balance -= stake;
      if (userId) {
        localStorage.setItem(`balance_${userId}`, balance);
      }
      balanceDisplay.textContent = balance.toFixed(2) + " RWF";
      isGameRunning = true;
      document.getElementById("startAviator").disabled = true;
      document.getElementById("cashoutAviator").disabled = false;
      document.getElementById("aviatorMessage").classList.remove("show");
      crashOdds = weightedRandomCrash();
      currentOdds = 1.00;
      aviatorInterval = setInterval(() => {
        if (!isGameRunning) return;
        currentOdds += 0.01;
        document.getElementById("oddsDisplay").textContent = currentOdds.toFixed(2) + "x";
        if (currentOdds >= crashOdds) {
          isGameRunning = false;
          clearInterval(aviatorInterval);
          document.getElementById("aviatorMessage").innerHTML = `<i class="fas fa-star" style="color: #ff4040;"></i> Crashed at ${crashOdds.toFixed(2)}x!`;
          document.getElementById("aviatorMessage").classList.add("show");
          if (crashOdds < 10) {
            crashHistory.unshift(crashOdds.toFixed(2));
            if (crashHistory.length > 10) crashHistory.pop();
            if (userId) {
              localStorage.setItem(`crashHistory_${userId}`, JSON.stringify(crashHistory));
            }
            updateCrashHistory();
          }
          document.getElementById("cashoutAviator").disabled = true;
          document.getElementById("startAviator").disabled = false;
        }
      }, 100);
    }

    function cashoutAviator() {
      if (!isGameRunning) return;
      isGameRunning = false;
      clearInterval(aviatorInterval);
      const payout = stakeAmount * currentOdds;
      balance += payout;
      if (userId) {
        localStorage.setItem(`balance_${userId}`, balance);
      }
      balanceDisplay.textContent = balance.toFixed(2) + " RWF";
      document.getElementById("aviatorMessage").innerHTML = `Cashed out at ${currentOdds.toFixed(2)}x! You won ${payout.toFixed(2)} RWF.`;
      document.getElementById("aviatorMessage").classList.add("show");
      document.getElementById("cashoutAviator").disabled = true;
      document.getElementById("startAviator").disabled = false;
    }

    function weightedRandomCrash() {
      const weight = Math.random();
      if (weight < 0.7) {
        return Math.random() * 9 + 1;
      } else if (weight < 0.9) {
        return Math.random() * 40 + 10;
      } else {
        return Math.random() * 50 + 50;
      }
    }

    function updateCrashHistory() {
      const crashHistoryList = document.getElementById("crashHistoryList");
      crashHistoryList.innerHTML = "";
      crashHistory.forEach(odd => {
        const li = document.createElement("li");
        li.textContent = `Crashed at ${odd}x`;
        crashHistoryList.appendChild(li);
      });
    }

    document.getElementById("openDeposit").addEventListener("click", () => {
      document.getElementById("depositModal").style.display = "flex";
      clearErrors();
    });

    document.getElementById("openWithdraw").addEventListener("click", () => {
      document.getElementById("withdrawModal").style.display = "flex";
      clearErrors();
    });

    const translations = {
      en: {
        home: "Home",
        live: "Live Now",
        sports: "Sports",
        virtual: "Virtual Games",
        help: "Help",
        settings: "Settings",
        deposit: "DEPOSIT",
        withdraw: "WITHDRAW",
        welcome: "YOUR BET MAKES YOUR WIN",
        booking: "Booking Code",
        load: "LOAD BETSLIP",
        empty: "Betslip is empty",
        learn: "LEARN HOW TO BET",
        boosted: "Boosted",
        mybets: "My Bets"
      },
      fr: {
        home: "Accueil",
        live: "En Direct",
        sports: "Sports",
        virtual: "Jeux Virtuels",
        help: "Aide",
        settings: "Paramètres",
        deposit: "DÉPOSER",
        withdraw: "RETIRER",
        welcome: "Bienvenue pour réaliser vos souhaits",
        booking: "Code de Réservation",
        load: "CHARGER LE PARI",
        empty: "Le coupon est vide",
        learn: "APPRENDRE À PARIER",
        boosted: "Boosté",
        mybets: "Mes Paris",
        remove:"effacer"
      },
      rw: {
        home: "Ahabanza",
        live: "irigukinwa",
        sports: "Imikino",
        virtual: "Imikino ya Mudasobwa",
        help: "Ubufasha",
        settings: "Guhindura",
        deposit: "bitsa",
        withdraw: "bikuza",
        welcome: "GUSHETA KWAWE NIKO GUTSINDA KWAWE",
        booking: "Kode yo Gutanga",
        load: "FUNGURA BETSLIP",
        empty: "Urupapuro rw'ibikenewe ruratose",
        learn: "MENYA UKO BAKINA",
        boosted: "byikubye",
        mybets: "bet yanjye"
      }
    };

    const langSelector = document.getElementById("langSelector");

    function updateLanguage(lang) {
      document.querySelectorAll("[data-i18n]").forEach(el => {
        const key = el.getAttribute("data-i18n");
        if (translations[lang][key]) {
          el.textContent = translations[lang][key];
        }
      });
    }

    langSelector.addEventListener("change", e => {
      updateLanguage(e.target.value);
    });

    updateLanguage("en");
    initUI();
  </script>
</body>
</html>