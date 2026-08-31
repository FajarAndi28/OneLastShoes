<!-- Font Awesome for the arrow icon -->
<link rel="stylesheet" href="https://cloudflare.com">

<!-- HTML -->
<button id="topBtn" onclick="scrollToTop()">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- CSS -->
<style>
    #topBtn {
        display: none;
        position: fixed;
        bottom: 40px;
        left: 20px;
        /* Placed at bottom left */
        z-index: 99;
        background-color: #3a75ac;
        color: white;
        border: none;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        cursor: pointer;
        font-size: 18px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    }

    #topBtn:hover {
        background-color: #232222;
    }
</style>

<!-- JavaScript -->
<script>
    window.onscroll = function() {
        let btn = document.getElementById("topBtn");
        if (document.documentElement.scrollTop > 100) {
            btn.style.display = "block";
        } else {
            btn.style.display = "none";
        }
    };

    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>