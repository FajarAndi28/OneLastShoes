<div id="chatbot-wrapper">
    <iframe
        src="chatbot/public/index.html"
        id="chatbot-frame"
        title="Chatbot">
    </iframe>
</div>

<style>
    /* body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        background-color: #f3f4f6;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        color: #374151;
    } */

    .content {
        text-align: center;
        padding: 2rem;
        max-width: 600px;
    }

    h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        color: #111827;
    }

    p {
        font-size: 1.1rem;
        line-height: 1.6;
    }


    #chatbot-wrapper {
        position: fixed;
        right: 20px;
        bottom: 20px;
        width: 380px;
        height: 600px;
        z-index: 9999;
    }

    #chatbot-frame {
        width: 100%;
        height: 100%;
        border: none;
    }
</style>