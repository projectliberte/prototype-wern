<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<style>
    .portfolioCard{
        line-height: 1.2;
        padding: 20px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(12px);
        border-radius: 15px;
        font-size:20px !important;
        display:flex;
        justify-content: space-between;
    }

    .light .portfolioCard select{
        border:none !important
    }

    .portfolioCard select{
        padding: 0px;
        background-color: transparent;
        border: navajowhite;
        box-shadow: none;
        font-size: 20px;
        font-weight: 700;
        max-width: 155px;
        background-size: 21px;
        margin-bottom: 10px;
    }

    .portfolioCard select:focus{
        outline: none;
        box-shadow: none;
        border:none
    }

    .portfolioCard .text-lg{
        font-size: 14px !important;
    }

    .balance-amount{
        font-size: 20px !important;
        font-weight: bold;
        color: #fff;
    }

    .portfolioCard .btn{
        padding: 5px 10px;
        min-height: unset;
        border: 2px solid rgba(255, 255, 255, 0.2);
        background: transparent;
        color: white;
        background: #4CAF50;
        font-size: 12px;
        margin-top: 60px;
    }

    .portfolioCard .right p {
        display: flex;
        align-items: center;
        color: #fff;
        gap: 5px;
        border: 1px solid #ffffff5c;
        padding: 2px 5px;
        border-radius: 50px;
        cursor: pointer;
    }

    .portfolioCard .right p img{
        width: 20px;
    }

    /* .portfolioCard .btn{
        font-size:12px
    } */

    .coin-card{
    background: rgba(255,255,255,0.18);
    border-radius: 16px;
    padding: 14px;
    margin-bottom: 20px;
    backdrop-filter: blur(10px);
    position: relative;
    color:#fff; /* ensure white text inside card */
  }

  .coin-card::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(#ff8d00a3, #ff8d0070, transparent, transparent);
    z-index: -1;
    filter: blur(20px);
  }

  .coin-head{
    display:flex;align-items:center;gap:10px;margin-bottom:8px;
  }
  .coin-badge{
    width:26px;height:26px;border-radius:50%;
    display:inline-flex;align-items:center;justify-content:center;
    font-size:12px;font-weight:700;background:#FFD54D;color:#000;
  }
  .coin-title{font-weight:600;}
  .coin-price{font-size:28px;font-weight:800;line-height:1;margin-top:2px;}

   /* Cards Section */
   .cards-section {
        padding: 20px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    /* .card {
        background: #2a2a2a;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: transform 0.2s;
    } */

    /* .card:hover {
        transform: translateY(-2px);
    } */

    .card-icon {
        width: 50px;
        height: 50px;
        background: #333;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 20px;
        color: #666;
        border: 2px dashed #444;
    }

    .voucher-icon {
        background: linear-gradient(45deg, #FF6B6B, #FF8E8E);
        border: none;
        color: white;
    }

    .card-title {
        font-size: 14px;
        font-weight: 500;
        color: #ccc;
    }

    /* Daily Streak Section */
    .daily-streak-section {
        background: rgba(255, 255, 255, 0.1);
        margin: 20px 0px;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .streak-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 20px;
    }

    .streak-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .streak-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(45deg, #ffc300, transparent);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 25px;
    }

    .streak-text {
        font-size: 14px;
    }

    .streak-count {
        font-size: 24px;
        font-weight: bold;
        margin-left: 5px;
    }

    .help-icon {
        margin-left: auto;
        width: 30px;
        height: 30px;
        border: 2px solid #ffffff78;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffffbd;
        cursor: pointer;
    }

    .days-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        margin-bottom: 20px;
        /* overflow-x: auto; */
        padding-bottom: 5px;
    }

    .day-item {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .day-circle {
        width: 25px;
        height: 25px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 4px;
        font-size: 14px;
        font-weight: 600;
        color: white;
    }

    .day-circle.inactive {
        background: #ffffff4f;
        color: #666;
    }

    .day-circle.missed {
        background: #FF4757;
        color: white;
    }

    .day-circle.achieved {
        background: #2ECC71;
        color: white;
    }

    .day-circle.current-achieved {
        background: #4A90E2;
        color: white;
    }

    .day-circle.missed::after {
        content: '✕';
        font-size: 16px;
    }

    .day-circle.achieved::after {
        content: '✓';
        font-size: 16px;
    }

    .day-date {
        font-size: 10px;
        color: #fff;
        text-align: center;
        line-height: 1.2;
        display: flex;
        align-items: center;
        justify-content: center;
        gap:2px
    }

    .day-date br{
        display: none;
    }

    .legend {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        font-size: 12px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        line-height: 1.2;
    }

    .legend-item span{
        opacity: 0.8;
    }

    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .legend-dot.green {
        background: #2ECC71;
    }

    .legend-dot.blue {
        background: #4A90E2;
    }

    .legend-dot.red {
        background: #FF4757;
    }

    .legend-dot.gray {
        background: #666;
    }

    /* Menu Section */
    .menu-section {
        padding: 0 20px 30px;
    }

    .accordion-item {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        margin-bottom: 10px;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(11px);
    }

    .accordion-item.active{
        background: #00000075;
    }

    .light .accordion-item.active{
        background: #0000000d;
    }
    

    .accordion-header {
        padding: 18px 20px;
        display: flex;
        align-items: center;
        cursor: pointer;
        transition: background 0.2s;
    }

    /* .accordion-header:hover {
        background: #333;
    } */

    .menu-icon {
        width: 24px;
        height: 24px;
        margin-right: 15px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .menu-text {
        flex: 1;
        font-size: 16px;
        font-weight: 500;
    }

    .notification-badge {
        background: #FF4757;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 600;
        margin-right: 10px;
    }

    .menu-arrow {
        color: #fff;
        font-size: 14px;
        transition: transform 0.3s ease;
    }

    .accordion-item.active .menu-arrow {
        transform: rotate(90deg);
    }

    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        /* background: #333; */
    }

    .accordion-content.active {
        max-height: 100%;
    }

    .accordion-body {
        padding: 20px;
        color: #ccc;
        font-size: 14px;
        line-height: 1.5;
    }

    .mobile-container{
        background: url(<?php echo WEb_ASSIST_PATH; ?>img/bg2.png), rgba(0, 105, 134, 1);
        background-position: 0px;
        background-repeat: no-repeat;
    }

    .form-input{
        background-color: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: white;
        padding: 10px;
    }

    .toggle-switch{
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: white;
        margin-bottom: 10px;
    }


    .badgesList{
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 10px;
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        border-radius: 10px;
        margin-bottom: 10px;
    }


    .badgesList .singleBadge{
        text-align: center;
        font-size: 10px;
    }

    .badgesList .singleBadge img{
        width: 40px;
        height: 40px;
    }

    .light .header .logo {
        color: #fff !important;
    }

    .light .header .coin {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
    }

    .light .btn-ghost {
        background: 1px solid rgba(0, 0, 0, 0.2) !important;
        color: #fff !important;
    }

    .light .profile-header::after{
        background: white;
    }

    .light div{
        color:black
    }

    .light .mobile-container{
        background:white !important
    }

    .light .tier-section {
    padding: 0;
    background: linear-gradient(135deg, #ffe9d9 0%, #ffe3c8 50%, #fff8f3 100%);
    }

    .light .tier-right-decoration {
        position: absolute;
        right: 0;
        top: 0;
        width: 60px;
        height: 100%;
        background: linear-gradient(45deg, rgb(0 0 0 / 9%), rgb(0 0 0 / 0%));
        transform: skewX(-15deg);
        transform-origin: top;
        z-index: -4;
    }

    .light .badgesList{
      background-color: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(0, 0, 0, 0.1) !important;
    }

    .light .daily-streak-section{
      background-color: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(0, 0, 0, 0.1) !important;
    }

    .light .accordion-item{
      background-color: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(0, 0, 0, 0.1) !important;
    }

    .light .help-icon{
        border: 2px solid #4f4f4f78;
    }

    .light .form-input{
        background-color: transparent;
        border: 1px solid #c1c1c1;
        color:black
    }

    .light .form-select{
        background-color: transparent;
        border: 1px solid #c1c1c1;
        color:black;
        box-shadow:none
    }

    .accordion-content{
        border-top: 1px solid #c1c1c1;
    }

    /* .impactPortfolio{
        margin: 0 20px;
    } */

    /* .impactPortfolio .wrap{
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 10px;
        border-radius: 10px;
    } */

    .impactPortfolio .wrap ul{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        padding:0px;
        margin:0px;
        gap:10px
    }

    .impactPortfolio .wrap ul li{
        list-style:none;
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 10px;
        border-radius: 10px;
    }

    .impactPortfolio .wrap ul li h6{
        font-size: 18px;
    }

    .impactPortfolio .wrap ul li i{
        font-style: normal;
        font-size: 30px;
    }

    .light .impactPortfolio .wrap ul li {
      list-style: none;
    background-color: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(0, 0, 0, 0.1) !important;
  }

  /* --- Custom wallet tabs --- */
.wallet-tabs {
  display: flex;
  gap: 10px;
  padding: 0px;
  /* border-bottom: 1px solid rgba(255,255,255,0.15); */
}
.light .wallet-tabs { border-bottom-color: rgba(0,0,0,0.12); }

.wallet-tabs .tab-btn {
    appearance: none;
    border: 1px solid rgba(255, 255, 255, 0.25);
    background: transparent;
    color: #fff;
    font-weight: 600;
    font-size: 14px;
    padding: 10px 14px;
    border-radius: 10px;
    cursor: pointer;
    transition: all .2s ease;
    width: 50%;
}
.light .wallet-tabs .tab-btn {
  border-color: rgba(0,0,0,0.25);
  color: #000;
}

.wallet-tabs .tab-btn.active {
  background: linear-gradient(91.82deg, rgb(255, 220, 81) 0.5%, rgba(255, 220, 81, 0) 114.21%);
  color: #000;
  border-color: transparent;
}

.tab-panels { padding: 16px 0px; }
.tab-panel { display: none; }
.tab-panel.active { display: block; }

    a{
        text-decoration: none;
    }

    /* Responsive adjustments */
    @media (max-width: 480px) {
        .mobile-container {
            max-width: 100%;
        }
    }

</style>

<?php
$profilePicture = session()->get('profile_picture');
$profilePictureUrl = !empty($profilePicture) 
    ? $profilePicture 
    : WEb_ASSIST_PATH . 'no_user.png';
?>
<div id="wallet-screen" class="">
    <div class="header header2">
        <a href="<?php echo WEb_BASE_PATH?>">
        <button class="header-back text-white">
            <i class="fas fa-arrow-left text-white"></i>
        </button>
        </a>
        <div class="header-title text-white">Wallet</div>
        <div class="dropdown">
                <div class="rounded-full flex items-center justify-center loggedUser" id="user">
                    <img src="<?php echo $profilePictureUrl; ?>" class="profile-pic" alt="">
                </div>

                <div class="moreMenu" id="userMenu">
                    <a href="profile">Profile</a>
                    <a href="https://projectlbt.visulz.com/logout">Logout</a>

                    <li>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="modeSwitcher">
                            Light Mode
                        </div>
                    </li>

                </div>
            </div>
    </div>


    <div class="p-4">
        <div class="wallet-tabs" role="tablist" aria-label="Wallet Tabs">
            <button class="tab-btn active" data-tab="wallet" role="tab" aria-selected="true" aria-controls="panel-wallet">Wallet</button>
            <button class="tab-btn" data-tab="transactions" role="tab" aria-selected="false" aria-controls="panel-transactions">Impact Portfolio</button>
        </div>

        <div class="tab-panels">
            <!-- ===== Wallet Panel ===== -->
            <div id="panel-wallet" class="tab-panel active" role="tabpanel">
            <!-- Balance Overview -->
            <div class="portfolioCard mb-4">
                <div class="left">
                <select class="form-select" id="cointype" name="cointype">
                    <option value="Liberte Coin">Liberte Coin</option>
                    <option value="Stable Coin">Stable Coin</option>
                    <option value="Liquidity Coin">Liquidity Coin</option>
                </select>
                <div class="balance-label" style="font-size:12px">Available Balance</div>
                <div class="balance-amount">AED <?= !empty($walk_details->summary->total_aed) ? $walk_details->summary->total_aed : '0.00' ?></div>
                <div class="flex mt-2">
                    <div style="padding-right: 20px">
                    <div class="text-lg font-bold"><?= !empty($walk_details->summary->total_miles) ? $walk_details->summary->total_miles : '0.00' ?></div>
                    <div class="text-xs opacity-80">Km</div>
                    </div>
                    <div style="padding-right: 20px">
                    <div class="text-lg font-bold"><?= !empty($walk_details->summary->total_calories) ? $walk_details->summary->total_calories : '0.00' ?></div>
                    <div class="text-xs opacity-80">Calories</div>
                    </div>
                    <div style="padding-right: 20px">
                    <div class="text-lg font-bold"><?= !empty($walk_details->summary->total_steps) ? $walk_details->summary->total_steps : '0' ?></div>
                    <div class="text-xs opacity-80">Steps</div>
                    </div>
                    <div>
                    <div class="text-lg font-bold"><?= !empty($walk_details->summary->total_litties) ? $walk_details->summary->total_litties : '0.00' ?></div>
                    <div class="text-xs opacity-80">Litties</div>
                    </div>
                </div>
                </div>
                <div class="right text-end">
                <a href="transactions">
                    <p class="text-sm" id="openTransactions"><img src="<?php echo WEb_ASSIST_PATH;?>img/c.png" alt=""> Transactions</p>
                </a>
                <button class="btn btn-ghost" type="button">Add Money</button>
                </div>
            </div>

            <!-- LBT -->
            <div id="card-lbt" class="coin-card">
                <div class="coin-head">
                <div class="coin-badge">LBT</div>
                <div class="coin-title">Liberte Coin (LBT)</div>
                </div>
                <div class="coin-price" id="price-lbt">$0.8713</div>
                <div id="chart-lbt" style="height:240px;"></div>
            </div>

            <!-- USDL -->
            <div id="card-usdl" class="coin-card hidden">
                <div class="coin-head">
                <div class="coin-badge">USDL</div>
                <div class="coin-title">Stable Coin (USDL)</div>
                </div>
                <div class="coin-price" id="price-usdl">$1.2115</div>
                <div id="chart-usdl" style="height:240px;"></div>
            </div>

            <!-- LGR -->
            <div id="card-lgr" class="coin-card hidden">
                <div class="coin-head">
                <div class="coin-badge">LGR</div>
                <div class="coin-title">Liberte Gold Reserve (LGR)</div>
                </div>
                <div class="coin-price" id="price-lgr">$7,485.11</div>
                <div id="chart-lgr" style="height:240px;"></div>
            </div>

            <!-- Badges -->
            <div class="badgeEarned mt-4 mb-4">
                <div class="badge1">
                <h5 class="mb-2">Your Badges</h5>
                <div class="badgesList">
                    <div class="singleBadge"><img src="<?php echo WEb_ASSIST_PATH; ?>img/bronze.png" alt="">06/01/25</div>
                    <div class="singleBadge"><img src="<?php echo WEb_ASSIST_PATH; ?>img/silver.png" alt="">09/01/25</div>
                    <div class="singleBadge"><img src="<?php echo WEb_ASSIST_PATH; ?>img/gold.png" alt="">06/02/25</div>
                    <div class="singleBadge"><img src="<?php echo WEb_ASSIST_PATH; ?>img/diamond.png" alt="">09/02/25</div>
                    <div class="singleBadge"><img src="<?php echo WEb_ASSIST_PATH; ?>img/bronze.png" alt="">15/02/25</div>
                </div>
                </div>
            </div>

            
               


            <!-- Daily Streak -->
            <!-- <div class="daily-streak-section">
                <div class="streak-header">
                    <div class="streak-info">
                        <div class="streak-icon">
                            <i class="fad fa-fire-flame-curved"></i>
                        </div>
                        <div>
                            <span class="streak-count">3</span>
                            <span class="streak-text">Daily streak</span>
                        </div>
                    </div>
                    <div class="help-icon">
                        <i class="fal fa-question"></i>
                    </div>
                </div>

                <div class="days-grid">
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>01</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>02</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle missed"></div>
                        <div class="day-date">Aug<br>03</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>04</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>05</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>06</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle missed"></div>
                        <div class="day-date">Aug<br>07</div>
                    </div>
                    
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>08</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>09</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>10</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle missed"></div>
                        <div class="day-date">Aug<br>11</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>12</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>13</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>14</div>
                    </div>
                    
                    <div class="day-item">
                        <div class="day-circle missed"></div>
                        <div class="day-date">Aug<br>15</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>16</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>17</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>18</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle achieved"></div>
                        <div class="day-date">Aug<br>19</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle today"></div>
                        <div class="day-date">Aug<br>20</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>21</div>
                    </div>
                    
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>22</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>23</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>24</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>25</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>26</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>27</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>28</div>
                    </div>
                    
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>29</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>30</div>
                    </div>
                    <div class="day-item">
                        <div class="day-circle inactive"></div>
                        <div class="day-date">Aug<br>31</div>
                    </div>
                </div>

                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-dot green"></div>
                        <span>Next tier target achieved</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot blue"></div>
                        <span>Current tier target achieved</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot red"></div>
                        <span>Missed current tier target</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot gray"></div>
                        <span>No data available</span>
                    </div>
                </div>
            </div> -->


            </div>

            <!-- ===== Transactions Panel ===== -->
            <div id="panel-transactions" class="tab-panel" role="tabpanel" aria-hidden="true">
                <div class="impactPortfolio">
                    <h3 class="mb-2">Your Impact Portfolio</h3>
                    <div class="wrap">
                    <ul>
                        <li><i> 🌳 </i><h6>247</h6><p class="text-sm">Trees Planted</p></li>
                        <li><i> 💧</i><h6>340L</h6><p class="text-sm">Clean Water Donated</p></li>
                        <li><i> 🍽️ </i><h6>156</h6><p class="text-sm">Meals Provided</p></li>
                        <li><i> 🛡️ </i><h6>89</h6><p class="text-sm">Safety Reports</p></li>
                        <li><i> ❤️</i><h6>12,45</h6><p class="text-sm">Lives Touched</p></li>
                        <li><i> 🥾</i><h6>1,232</h6><p class="text-sm">Interaction</p></li>
                    </ul>
                    </div>
                </div>
                
            </div>
        </div>
    </div>



    
    <!-- <div class="p-4">
        <div class="portfolioCard mb-6">

            <div class="left">
                <select class="form-select" id="cointype" name="cointype">
                    <option value="Liberte Coin">Liberte Coin</option>
                    <option value="Stable Coin">Stable Coin</option>
                    <option value="Liquidity Coin">Liquidity Coin</option>
                </select>
                <div class="balance-label" style="font-size:12px">Available Balance</div>
                    <div class="balance-amount">AED <?= !empty($walk_details->summary->total_aed) ? $walk_details->summary->total_aed : '0.00' ?></div>
                    <div class="flex mt-2">
                        <div class="" style="padding-right: 20px">
                            <div class="text-lg font-bold"><?= !empty($walk_details->summary->total_miles) ? $walk_details->summary->total_miles : '0.00' ?></div>
                            <div class="text-xs opacity-80">Km</div>
                        </div>
                        <div class="" style="padding-right: 20px">
                            <div class="text-lg font-bold"><?= !empty($walk_details->summary->total_calories) ? $walk_details->summary->total_calories : '0.00' ?></div>
                            <div class="text-xs opacity-80">Calories</div>
                        </div>
                        <div style="padding-right: 20px">
                            <div class="text-lg font-bold"><?= !empty($walk_details->summary->total_steps) ? $walk_details->summary->total_steps : '0' ?></div>
                            <div class="text-xs opacity-80">Steps</div>
                        </div>

                        <div>
                            <div class="text-lg font-bold"><?= !empty($walk_details->summary->total_litties) ? $walk_details->summary->total_litties : '0.00' ?></div>
                            <div class="text-xs opacity-80">Litties</div>
                        </div>
                </div>
            </div>
            
            <div class="right text-end">
                <p class="text-sm"><img src="<?php echo WEb_ASSIST_PATH;?>img/c.png" alt=""> My Rewards</p>

                <button class="btn btn-ghost" type="button">Add Money</button>
            </div>


        </div>



        <div id="card-lbt" class="coin-card">
        <div class="coin-head">
            <div class="coin-badge">LBT</div>
            <div class="coin-title">Liberte Coin (LBT)</div>
        </div>
        <div class="coin-price" id="price-lbt">$0.8713</div>
        <div id="chart-lbt" style="height:240px;"></div>
        </div>

        <div id="card-usdl" class="coin-card hidden">
        <div class="coin-head">
            <div class="coin-badge">USDL</div>
            <div class="coin-title">Stable Coin (USDL)</div>
        </div>
        <div class="coin-price" id="price-usdl">$1.2115</div>
        <div id="chart-usdl" style="height:240px;"></div>
        </div>

        <div id="card-lgr" class="coin-card hidden">
        <div class="coin-head">
            <div class="coin-badge">LGR</div>
            <div class="coin-title">Liberte Gold Reserve (LGR)</div>
        </div>
        <div class="coin-price" id="price-lgr">$7,485.11</div>
        <div id="chart-lgr" style="height:240px;"></div>
        </div>




        <div class="badgeEarned mt-4 mb-4">
       
       <div class="badge1">
           <h5 class="mb-2">Your Badges</h5>
           <div class="badgesList">        
               <div class="singleBadge">
                   <img src="<?php echo WEb_ASSIST_PATH; ?>img/bronze.png" alt="">
                   06/01/25
               </div>
   
               <div class="singleBadge">
                   <img src="<?php echo WEb_ASSIST_PATH; ?>img/silver.png" alt="">
                   09/01/25
               </div>
   
               <div class="singleBadge">
                   <img src="<?php echo WEb_ASSIST_PATH; ?>img/gold.png" alt="">
                   06/02/25
               </div>
   
               <div class="singleBadge">
                   <img src="<?php echo WEb_ASSIST_PATH; ?>img/diamond.png" alt="">
                   09/02/25
               </div>

               <div class="singleBadge">
                   <img src="<?php echo WEb_ASSIST_PATH; ?>img/bronze.png" alt="">
                   15/02/25
               </div>
   
           </div>
       </div>
   
    </div>

    <div class="impactPortfolio">
        <h5 class="mb-2">Your Impact Portfolio</h5>

        <div class="wrap">
        <ul>
            <li>
                <i> 🌳 </i>
                <h6>247</h6>
                <p class="text-sm">Trees Planted</p>
            </li>
            <li>
                <i> 💧</i>
                <h6>340L</h6>
                <p class="text-sm">Clean Water Donated</p>
            </li>
            <li>
                <i> 🍽️ </i>
                <h6>156</h6>
                <p class="text-sm">Meals Provided</p>
            </li>
            <li>
                <i> 🛡️ </i>
                <h6>89</h6>
                <p class="text-sm">Safety Reports</p>
            </li>
            <li>
                <i> ❤️</i>
                <h6>12,45</h6>
                <p class="text-sm">Lives Touched</p>
            </li>
            <li>
                <i> 🥾</i>
                <h6>1,232</h6>
                <p class="text-sm">Interaction</p>
            </li>
        </ul>
        </div>
        
    </div>

    <div class="daily-streak-section">
        <div class="streak-header">
            <div class="streak-info">
                <div class="streak-icon">
                    <i class="fad fa-fire-flame-curved"></i>
                </div>
                <div>
                    <span class="streak-count">3</span>
                    <span class="streak-text">Daily streak</span>
                </div>
            </div>
            <div class="help-icon">
                <i class="fal fa-question"></i>
            </div>
        </div>

        <div class="days-grid">
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>01</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>02</div>
            </div>
            <div class="day-item">
                <div class="day-circle missed"></div>
                <div class="day-date">Aug<br>03</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>04</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>05</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>06</div>
            </div>
            <div class="day-item">
                <div class="day-circle missed"></div>
                <div class="day-date">Aug<br>07</div>
            </div>
            
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>08</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>09</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>10</div>
            </div>
            <div class="day-item">
                <div class="day-circle missed"></div>
                <div class="day-date">Aug<br>11</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>12</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>13</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>14</div>
            </div>
            
            <div class="day-item">
                <div class="day-circle missed"></div>
                <div class="day-date">Aug<br>15</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>16</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>17</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>18</div>
            </div>
            <div class="day-item">
                <div class="day-circle achieved"></div>
                <div class="day-date">Aug<br>19</div>
            </div>
            <div class="day-item">
                <div class="day-circle today"></div>
                <div class="day-date">Aug<br>20</div>
            </div>
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>21</div>
            </div>
            
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>22</div>
            </div>
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>23</div>
            </div>
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>24</div>
            </div>
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>25</div>
            </div>
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>26</div>
            </div>
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>27</div>
            </div>
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>28</div>
            </div>
            
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>29</div>
            </div>
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>30</div>
            </div>
            <div class="day-item">
                <div class="day-circle inactive"></div>
                <div class="day-date">Aug<br>31</div>
            </div>
        </div>

        <div class="legend">
            <div class="legend-item">
                <div class="legend-dot green"></div>
                <span>Next tier target achieved</span>
            </div>
            <div class="legend-item">
                <div class="legend-dot blue"></div>
                <span>Current tier target achieved</span>
            </div>
            <div class="legend-item">
                <div class="legend-dot red"></div>
                <span>Missed current tier target</span>
            </div>
            <div class="legend-item">
                <div class="legend-dot gray"></div>
                <span>No data available</span>
            </div>
        </div>
    </div>
        
    <div class="card">
        <h3 class="font-semibold mb-4">
            Recent Transactions
        </h3>
        <div class="list-item">
            <div class="list-icon bg-success text-white">
                <i class="fas fa-plus"></i>
            </div>
            <div class="flex-1">
                <div class="font-semibold">Walking Reward</div>
                <div class="text-sm text-white">1,500 steps completed • 2 hours ago</div>
            </div>
            <div class="text-right">
                <div class="text-white font-semibold text-sm">₿ 15.0 Litties</div>
                <div class="text-sm text-white">$15.00</div>
            </div>
        </div>
        <div class="list-item">
            <div class="list-icon bg-primary text-white">
                <i class="fas fa-handshake"></i>
            </div>
            <div class="flex-1">
                <div class="font-semibold">Social Interaction</div>
                <div class="text-sm text-white">Met Sarah Al-Zahra • 3 hours ago</div>
            </div>
            <div class="text-right">
                <div class="text-white font-semibold text-sm">₿ 5 Litties</div>
                <div class="text-sm text-white">Social reward</div>
            </div>
        </div>
        <div class="list-item">
            <div class="list-icon bg-accent text-white">
                <i class="fas fa-share-alt"></i>
            </div>
            <div class="flex-1">
                <div class="font-semibold">Referral Bonus</div>
                <div class="text-sm text-white">Emma Wilson joined • Yesterday</div>
            </div>
            <div class="text-right">
                <div class="text-white font-semibold text-sm">₿ 50.0 Litties</div>
                <div class="text-sm text-white">$50.00</div>
            </div>
        </div>
        <div class="list-item">
            <div class="list-icon bg-warning text-white">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="flex-1">
                <div class="font-semibold">Safety Report Reward</div>
                <div class="text-sm text-white">Pothole report verified • 2 days ago</div>
            </div>
            <div class="text-right">
                <div class="text-white font-semibold text-sm">₿ 10 Litties</div>
                <div class="text-sm text-white">Civic reward</div>
            </div>
        </div>
    </div> -->


    </div>
</div>

<script>
  const coinMap = {
    "Liberte Coin": { card: "card-lbt", chart: "chart-lbt", key: "lbt" },
    "Stable Coin":  { card: "card-usdl", chart: "chart-usdl", key: "usdl" },
    "Liquidity Coin": { card: "card-lgr", chart: "chart-lgr", key: "lgr" }
  };

  // Demo data
  const seriesData = {
    lbt: [0.42,0.55,0.61,0.54,0.68,0.71,0.64,0.73,0.80,0.8713],
    usdl:[1.001,1.002,1.004,1.009,1.006,1.003,1.005,1.004,1.002,1.2115],
    lgr: [6200,6400,6100,6700,7000,6900,7100,7350,7485,7485.11]
  };

  let charts = {};

  // Function to get theme colors
  function getThemeColors() {
    const isLightMode = $('.app-container').hasClass('light');
    
    if (isLightMode) {
      return {
        lineColor: '#000000',
        fillColor: '#000000',
        textColor: '#000000',
        gridColor: 'rgba(0,0,0,0.15)'
      };
    } else {
      return {
        lineColor: '#ffffff',
        fillColor: '#ffffff', 
        textColor: '#ffffff',
        gridColor: 'rgba(255,255,255,0.15)'
      };
    }
  }

  // Area chart options with dynamic colors
  const makeOptions = (name, data, yFmt) => {
    const colors = getThemeColors();
    
    return {
      chart: { 
        type: 'area', 
        height: 240, 
        toolbar: { show: false }, 
        zoom: { enabled: false }, 
        foreColor: colors.textColor 
      },
      series: [{ name, data }],
      stroke: { 
        curve: 'smooth', 
        width: 2, 
        colors: [colors.lineColor] 
      },
      fill: { 
        type: 'gradient', 
        gradient: { 
          shadeIntensity: 1, 
          opacityFrom: 0.5, 
          opacityTo: 0.05, 
          stops: [0, 90, 100], 
          colorStops: [
            { offset: 0, color: colors.fillColor, opacity: 0.5 }, 
            { offset: 100, color: colors.fillColor, opacity: 0.05 }
          ]
        } 
      },
      dataLabels: { enabled: false },
      grid: { borderColor: colors.gridColor },
      xaxis: { 
        labels: { style: { colors: colors.textColor } }, 
        axisBorder: { show: false }, 
        axisTicks: { show: false }, 
        tooltip: { enabled: false } 
      },
      yaxis: { 
        labels: { 
          style: { colors: colors.textColor }, 
          formatter: yFmt || (v => v) 
        } 
      },
      tooltip: { theme: 'dark' },
      colors: [colors.lineColor]
    };
  };

  // Function to initialize charts
  function initializeCharts() {
    // Destroy existing charts if they exist
    Object.values(charts).forEach(chart => {
      if (chart) chart.destroy();
    });

    charts = {
      lbt: new ApexCharts(
        document.querySelector('#chart-lbt'),
        makeOptions('LBT', seriesData.lbt, v => '$' + v.toFixed(4))
      ),
      usdl: new ApexCharts(
        document.querySelector('#chart-usdl'),
        makeOptions('USDL', seriesData.usdl, v => '$' + v.toFixed(4))
      ),
      lgr: new ApexCharts(
        document.querySelector('#chart-lgr'),
        makeOptions('LGR', seriesData.lgr, v => '$' + Math.round(v))
      )
    };

    charts.lbt.render();
    charts.usdl.render();
    charts.lgr.render();
  }

  // Function to update chart colors
  function updateChartColors() {
    const colors = getThemeColors();
    
    Object.values(charts).forEach(chart => {
      if (chart) {
        chart.updateOptions({
          chart: { foreColor: colors.textColor },
          stroke: { colors: [colors.lineColor] },
          fill: {
            gradient: {
              colorStops: [
                { offset: 0, color: colors.fillColor, opacity: 0.5 },
                { offset: 100, color: colors.fillColor, opacity: 0.05 }
              ]
            }
          },
          grid: { borderColor: colors.gridColor },
          xaxis: { labels: { style: { colors: colors.textColor } } },
          yaxis: { labels: { style: { colors: colors.textColor } } },
          colors: [colors.lineColor]
        });
      }
    });
  }

  function updateCoinView(selectedText) {
    Object.values(coinMap).forEach(({ card }) => {
      document.getElementById(card).classList.add('hidden');
    });
    const target = coinMap[selectedText];
    if (target) document.getElementById(target.card).classList.remove('hidden');
  }

  // Initialize everything
  $(document).ready(function() {
    initializeCharts();
    updateCoinView(document.getElementById('cointype').value);

    // Handle coin type change
    document.getElementById('cointype').addEventListener('change', function () {
      updateCoinView(this.value);
    });

    // Handle theme change - listen for changes on the mode switcher
    $('#modeSwitcher').on('change', function() {
      // Small delay to ensure theme class is applied first
      setTimeout(() => {
        updateChartColors();
      }, 100);
    });

    // Also check for theme on page load
    setTimeout(() => {
      updateChartColors();
    }, 500);
  });



  // --- Custom wallet tabs logic ---
(function () {
  const tabButtons = document.querySelectorAll('.wallet-tabs .tab-btn');
  const panels = document.querySelectorAll('.tab-panel');

  function activateTab(name) {
    tabButtons.forEach(btn => {
      const active = btn.dataset.tab === name;
      btn.classList.toggle('active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });

    panels.forEach(panel => {
      const isActive = panel.id === `panel-${name}`;
      panel.classList.toggle('active', isActive);
      panel.setAttribute('aria-hidden', isActive ? 'false' : 'true');
    });

    // If we returned to Wallet, refresh chart colors/sizing just in case
    if (name === 'wallet') {
      setTimeout(() => {
        updateChartColors && updateChartColors();
        // If you want to be extra-safe with sizing:
        if (window.charts) {
          Object.values(window.charts).forEach(ch => ch && ch.resize && ch.resize());
        }
      }, 50);
    }
  }

  tabButtons.forEach(btn => {
    btn.addEventListener('click', () => activateTab(btn.dataset.tab));
  });

  // Default: keep "wallet" active (matches markup)
  activateTab('wallet');
})();


</script>