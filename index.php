<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>XIRUS MODZ • KEY SYSTEM</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    min-height:100vh;
    background:radial-gradient(circle at top,#12002a,#040008);
    font-family:Orbitron,sans-serif;
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:15px;
}

/* MAIN CARD */
.card{
    width:100%;
    max-width:420px;
    background:#0b0018;
    border-radius:20px;
    padding:25px;
    box-shadow:0 0 35px rgba(161,0,255,.45);
    text-align:center;
}

/* LOGO */
.logo{
    width:120px;
    margin:0 auto 15px;
    display:block;
    filter:drop-shadow(0 0 15px #a100ff);
}

/* TITLE */
.title{
    font-size:22px;
    font-weight:700;
    margin-bottom:20px;
    text-shadow:0 0 12px #a100ff;
}

/* SERVER BOX */
.server-box{
    background:#060010;
    border:1px solid #2a003d;
    border-radius:14px;
    padding:15px;
    margin-bottom:18px;
}

/* RADIO */
.server{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:12px;
    margin-bottom:10px;
    border-radius:10px;
    background:#0d001a;
    cursor:pointer;
    border:1px solid #2a003d;
}
.server:last-child{margin-bottom:0}
.server input{display:none}
.server span{
    color:#aaa;
    font-size:14px;
}
.server input:checked + span{
    color:#00f2ff;
    text-shadow:0 0 8px #00f2ff;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    background:linear-gradient(90deg,#a100ff,#ff004c);
    color:#fff;
}
button:hover{
    box-shadow:0 0 20px #ff004c;
}

/* INFO */
.info{
    margin-top:15px;
    font-size:12px;
    color:#aaa;
}

/* SMALL DEVICES */
@media(max-width:360px){
    .title{font-size:18px}
    .logo{width:100px}
}
</style>
</head>

<body>

<div class="card">

    <!-- LOGO -->
    <img src="logo.png" class="logo" alt="XIRUS MODZ">

    <div class="title">XIRUS MODZ KEY SYSTEM</div>

    <!-- SERVER SELECT -->
    <form action="go.php" method="get">

        <div class="server-box">
            <label class="server">
                <input type="radio" name="id" value="1" required>
                <span>SERVER 1 • FAST</span>
            </label>

            <label class="server">
                <input type="radio" name="id" value="2">
                <span>SERVER 2 • STABLE</span>
            </label>

            <label class="server">
                <input type="radio" name="id" value="3">
                <span>SERVER 3 • BACKUP</span>
            </label>
        </div>

        <!-- GO BUTTON -->
        <button type="submit">GENERATE KEY</button>
    </form>

    <div class="info">
        Select any server and complete task to get key
    </div>

</div>

</body>
</html>
