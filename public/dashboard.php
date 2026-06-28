<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/dashboard.css">
    <title>PaperBridge | Dashboard</title>
</head>
<body>
    <header>
        <div id="left">
            <h1 id="title">PaperBridge</h1>
        </div>
        <div id="right">
            <!--Change To Users Name-->
            <p id="users-name">Alex</p>
        </div>
    </header>
    <main>
        <section id="top">
            <div id="top">
                <!--change "span" to users name-->
                <h2 id="heading">Welcome back, <span>Alex</span>👋</h2>
                <p id="paragraph">Turn your documents into clear next steps.</p>
            </div>
            <div id="bottom">
                <div id="cases-card">
                    <div id="top">
                        <p id="title">Active Cases</p>
                    </div>
                    <div id="bottom">
                        <p id="cases-value">0</p>
                    </div>
                    
                </div>
                <div id="docs-card">
                    <div id="top">
                        <p id="title">Missing Docs</p>
                    </div>
                    <div id="bottom">
                        <p id="docs-value">0</p>
                    </div>
                </div>
                <div id="followups-card">
                    <div id="top">
                        <p id="title">Follow-ups</p>
                    </div>
                    <div id="bottom">
                        <p id="followups-value">0</p>
                    </div>
                </div>
                <div id="completed-card">
                    <div id="top">
                        <p id="title">Completed</p>
                    </div>
                    <div id="bottom">
                        <p id="completed-value">0</p>
                    </div>
                </div>
            </div>
        </section>
        <section id="middle-top">
            <div id="top">
                <h3 id="title">Start a New Case</h3>
                <p id="paragraph">Upload or paste a document/image and PaperBridge will help you understand it</p>
            </div>
            <div id="bottom">
                <button id="new-case-btn">+ New Case</button>
                <textarea 
                    name="case-text-box" 
                    id="case-text-box" 
                    rows="10" 
                    cols="50"
                    placeholder="Paste your document, message, rejection letter, or application text here..."
                ></textarea>
                <button type="submit" id="case-submit-btn">Submit Document</button>
            </div>
        </section>
        <section id="middle-bottom">
            <div id="top">
                <h3 id="title">My Cases</h3>
            </div>
            <div id="case-container">

            </div>
        </section>
        <section id="bottom">
            <div id="top">
                <h3 id="title">Upcoming Reminders</h3>
            </div>
            <div id="bottom">
                <div id="reminders-container">

                </div>
            </div>
        </section>
    </main>
</body>
</html>