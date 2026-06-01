<nav class="scanova-navbar">

    <div class="logo">

        <a href="/dashboard">

            SCANOVA

        </a>

    </div>

    <div class="menu-group">

        <a href="/dashboard" class="menu-box">
            🏠 Dashboard
        </a>

        <a href="/history" class="menu-box">
            🧾 Riwayat
        </a>

        <a href="/statistics" class="menu-box">
            📊 Statistik
        </a>

        <a href="/tips" class="menu-box">
            🤖 AI Tips
        </a>

    </div>

    <div class="user-section">

        <span class="user-name">

            {{ Auth::user()->name }}

        </span>

        <form
            action="{{ route('logout') }}"
            method="POST">

            @csrf

            <button
                type="submit"
                class="logout-btn">

                Logout

            </button>

        </form>

    </div>

</nav>

<style>

.scanova-navbar{

    background:#111111;

    border-bottom:1px solid #d4af37;

    padding:15px 25px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    flex-wrap:wrap;

    gap:15px;

    box-shadow:0 0 12px rgba(
        212,
        175,
        55,
        .15
    );
}

.logo a{

    color:#d4af37;

    text-decoration:none;

    font-size:28px;

    font-weight:700;

    letter-spacing:1px;
}

.menu-group{

    display:flex;

    gap:12px;

    flex-wrap:wrap;
}

.menu-box{

    background:#1a1a1a;

    border:1px solid #d4af37;

    color:white;

    text-decoration:none;

    padding:10px 18px;

    border-radius:12px;

    font-weight:500;

    transition:.3s;
}

.menu-box:hover{

    background:#d4af37;

    color:black;

    transform:translateY(-2px);

    box-shadow:0 0 10px rgba(
        212,
        175,
        55,
        .4
    );
}

.user-section{

    display:flex;

    align-items:center;

    gap:15px;
}

.user-name{

    color:#d4af37;

    font-weight:600;
}

.logout-btn{

    background:#d4af37;

    color:black;

    border:none;

    padding:10px 15px;

    border-radius:10px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;
}

.logout-btn:hover{

    background:#f3c85a;
}

@media(max-width:768px){

    .scanova-navbar{

        flex-direction:column;

        text-align:center;
    }

    .menu-group{

        justify-content:center;

        width:100%;
    }

    .menu-box{

        flex:1;

        min-width:130px;

        text-align:center;
    }

    .user-section{

        flex-direction:column;
    }
}

</style>