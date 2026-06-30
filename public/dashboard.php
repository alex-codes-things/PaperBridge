<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: auth.php");
    exit();
}

$firstName = $_SESSION["user_first_name"] ?? "User";

$caseErrors = $_SESSION["case_errors"] ?? [];
$caseOld = $_SESSION["case_old"] ?? [];
$caseSuccess = $_SESSION["case_success"] ?? "";

unset($_SESSION["case_errors"], $_SESSION["case_old"], $_SESSION["case_success"]);

function oldValue(string $field, string $default = ""): string
{
    global $caseOld;
    return htmlspecialchars($caseOld[$field] ?? $default);
}

function selectedValue(string $field, string $value, string $default = ""): string
{
    global $caseOld;
    $currentValue = $caseOld[$field] ?? $default;
    return $currentValue === $value ? "selected" : "";
}

function errorText(string $field): string
{
    global $caseErrors;
    return htmlspecialchars($caseErrors[$field] ?? "");
}

$dialogHasErrors = !empty($caseErrors);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/dashboard.css">
    <title>PaperBridge | Dashboard</title>
</head>

<body>

    <div class="background-shapes" aria-hidden="true">
        <div class="shape shape-one"></div>
        <div class="shape shape-two"></div>
        <div class="shape shape-three"></div>
        <div class="shape-grid"></div>
    </div>

    <header class="site-header">
        <div class="header-brand">
            <h1 class="app-logo">PaperBridge</h1>
        </div>

        <nav class="header-nav" aria-label="Dashboard navigation">
            <button type="button" class="nav-button active" onclick="window.location.href='dashboard.php'">
                Dashboard
            </button>

            <button type="button" class="nav-button" onclick="window.location.href='logout.php'">
                Logout
            </button>
        </nav>

        <div class="user-pill">
            <?= htmlspecialchars($firstName) ?>
        </div>
    </header>

    <main class="dashboard-layout">

        <?php if ($caseSuccess !== ""): ?>
            <div class="page-alert success-alert">
                <?= htmlspecialchars($caseSuccess) ?>
            </div>
        <?php endif; ?>

        <!-- Welcome / Stats -->
        <section class="dashboard-card welcome-card">
            <div class="section-header">
                <div>
                    <p class="eyebrow">Personal workspace</p>

                    <h2 class="page-heading">
                        Welcome back, <span><?= htmlspecialchars($firstName) ?></span> 👋
                    </h2>

                    <p class="section-description">
                        Turn confusing documents into clear next steps, tracked cases, and simple follow-ups.
                    </p>
                </div>

                <button type="button" class="btn btn-primary welcome-action" data-open-case-dialog>
                    + Add Case Manually
                </button>
            </div>

            <div class="stats-grid" aria-label="Dashboard statistics">
                <article class="stat-card">
                    <div class="stat-icon">📂</div>
                    <p class="stat-label">Active Cases</p>
                    <p class="stat-value" id="active-cases-value">0</p>
                </article>

                <article class="stat-card">
                    <div class="stat-icon">📄</div>
                    <p class="stat-label">Missing Docs</p>
                    <p class="stat-value" id="missing-docs-value">0</p>
                </article>

                <article class="stat-card">
                    <div class="stat-icon">⏰</div>
                    <p class="stat-label">Follow-ups</p>
                    <p class="stat-value" id="followups-value">0</p>
                </article>

                <article class="stat-card">
                    <div class="stat-icon">✅</div>
                    <p class="stat-label">Completed</p>
                    <p class="stat-value" id="completed-value">0</p>
                </article>
            </div>
        </section>

        <!-- New Case / Document Analysis -->
        <section class="dashboard-card action-card">
            <div class="section-header compact">
                <div>
                    <p class="eyebrow">Start here</p>

                    <h3 class="section-title">Start a New Case</h3>

                    <p class="section-description">
                        Add a case manually now, or paste a document for future AI analysis.
                    </p>
                </div>
            </div>

            <div class="case-actions">
                <button type="button" class="btn btn-secondary" data-open-case-dialog>
                    + Add Case Manually
                </button>
            </div>

            <form class="document-form" action="#" method="post">
                <label for="document-text" class="form-label">Document or message text</label>

                <textarea
                    name="document_text"
                    id="document-text"
                    class="document-textarea"
                    rows="10"
                    placeholder="Paste your document, message, rejection letter, or application text here..."></textarea>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Analyze Document
                    </button>

                    <p class="helper-text">
                        AI analysis will be connected later. For now, use manual case creation.
                    </p>
                </div>
            </form>
        </section>

        <!-- My Cases -->
        <section class="dashboard-card cases-card">
            <div class="section-header compact">
                <div>
                    <p class="eyebrow">Case tracking</p>
                    <h3 class="section-title">My Cases</h3>
                </div>

                <button type="button" class="text-button" data-open-case-dialog>
                    Create case
                </button>
            </div>

            <div class="empty-state" id="cases-list">
                <div class="empty-icon">📄</div>

                <h4>No cases yet</h4>

                <p>
                    Create your first case manually to start tracking documents, actions, and follow-ups.
                </p>

                <button type="button" class="btn btn-secondary" data-open-case-dialog>
                    + Add First Case
                </button>
            </div>
        </section>

        <!-- Reminders -->
        <section class="dashboard-card reminders-card">
            <div class="section-header compact">
                <div>
                    <p class="eyebrow">Next actions</p>
                    <h3 class="section-title">Upcoming Reminders</h3>
                </div>
            </div>

            <div class="empty-state small" id="reminders-list">
                <div class="empty-icon">⏰</div>

                <h4>No reminders yet</h4>

                <p>
                    Reminders will appear here when your cases have due dates or follow-up actions.
                </p>
            </div>
        </section>

    </main>

    <!-- Add Case Dialog -->
    <dialog id="add-case-dialog" class="case-dialog" data-has-errors="<?= $dialogHasErrors ? "true" : "false" ?>">
        <div class="dialog-card">
            <div class="dialog-header">
                <div>
                    <p class="eyebrow">Manual case</p>
                    <h3 class="dialog-title">Add a New Case</h3>
                    <p class="dialog-description">
                        Create a case to track an application, claim, complaint, document request, or follow-up.
                    </p>
                </div>

                <button type="button" class="dialog-close-button" data-close-case-dialog aria-label="Close add case dialog">
                    ×
                </button>
            </div>

            <?php if (!empty($caseErrors["general"])): ?>
                <div class="form-alert error-alert">
                    <?= htmlspecialchars($caseErrors["general"]) ?>
                </div>
            <?php endif; ?>

            <form class="case-form" action="actions/create-case.php" method="post" novalidate>

                <!-- Case Title -->
                <div class="form-group">
                    <div class="label-row">
                        <label for="case-title-input" class="form-label">Case Title</label>

                        <div class="label-tools">
                            <span class="required-badge">Required</span>

                            <span class="info-wrapper">
                                <button type="button" class="info-button" aria-label="What is case title?">i</button>
                                <span class="field-tooltip" role="tooltip">
                                    Give the case a clear name so you can find it again later.
                                </span>
                            </span>
                        </div>
                    </div>

                    <input
                        type="text"
                        name="title"
                        id="case-title-input"
                        class="form-input"
                        placeholder="e.g. SASSA Grant Application"
                        value="<?= oldValue("title") ?>"
                        aria-describedby="case-title-error"
                        required>

                    <p class="field-error" id="case-title-error"><?= errorText("title") ?></p>
                </div>

                <!-- Category -->
                <div class="form-group">
                    <div class="label-row">
                        <label for="category-input" class="form-label">Category</label>

                        <div class="label-tools">
                            <span class="optional-badge">Optional</span>

                            <span class="info-wrapper">
                                <button type="button" class="info-button" aria-label="What is category?">i</button>
                                <span class="field-tooltip" role="tooltip">
                                    Choose what kind of admin case this is, such as a grant, claim, school application, or complaint.
                                </span>
                            </span>
                        </div>
                    </div>

                    <select name="category" id="category-input" class="form-select" aria-describedby="category-error">
                        <option value="">Select a category</option>
                        <option value="Grant Application" <?= selectedValue("category", "Grant Application") ?>>Grant Application</option>
                        <option value="School Application" <?= selectedValue("category", "School Application") ?>>School Application</option>
                        <option value="Insurance Claim" <?= selectedValue("category", "Insurance Claim") ?>>Insurance Claim</option>
                        <option value="Municipal Complaint" <?= selectedValue("category", "Municipal Complaint") ?>>Municipal Complaint</option>
                        <option value="Home Affairs" <?= selectedValue("category", "Home Affairs") ?>>Home Affairs</option>
                        <option value="Clinic / Medical Admin" <?= selectedValue("category", "Clinic / Medical Admin") ?>>Clinic / Medical Admin</option>
                        <option value="Legal Aid" <?= selectedValue("category", "Legal Aid") ?>>Legal Aid</option>
                        <option value="Other" <?= selectedValue("category", "Other") ?>>Other</option>
                    </select>

                    <p class="field-error" id="category-error"><?= errorText("category") ?></p>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <div class="label-row">
                        <label for="status-input" class="form-label">Status</label>

                        <div class="label-tools">
                            <span class="required-badge">Required</span>

                            <span class="info-wrapper">
                                <button type="button" class="info-button" aria-label="What is status?">i</button>
                                <span class="field-tooltip" role="tooltip">
                                    The current stage of the case. Start with “New” if you are not sure.
                                </span>
                            </span>
                        </div>
                    </div>

                    <select name="status" id="status-input" class="form-select" aria-describedby="status-error" required>
                        <option value="New" <?= selectedValue("status", "New", "New") ?>>New</option>
                        <option value="Missing Documents" <?= selectedValue("status", "Missing Documents", "New") ?>>Missing Documents</option>
                        <option value="Ready to Submit" <?= selectedValue("status", "Ready to Submit", "New") ?>>Ready to Submit</option>
                        <option value="Submitted" <?= selectedValue("status", "Submitted", "New") ?>>Submitted</option>
                        <option value="Waiting for Response" <?= selectedValue("status", "Waiting for Response", "New") ?>>Waiting for Response</option>
                        <option value="Follow-up Needed" <?= selectedValue("status", "Follow-up Needed", "New") ?>>Follow-up Needed</option>
                        <option value="Completed" <?= selectedValue("status", "Completed", "New") ?>>Completed</option>
                    </select>

                    <p class="field-error" id="status-error"><?= errorText("status") ?></p>
                </div>

                <!-- Reference Number -->
                <div class="form-group">
                    <div class="label-row">
                        <label for="reference-input" class="form-label">Reference Number</label>

                        <div class="label-tools">
                            <span class="optional-badge">Optional</span>

                            <span class="info-wrapper">
                                <button type="button" class="info-button" aria-label="What is reference number?">i</button>
                                <span class="field-tooltip" role="tooltip">
                                    Use this for application numbers, claim numbers, ticket numbers, or official reference codes.
                                </span>
                            </span>
                        </div>
                    </div>

                    <input
                        type="text"
                        name="reference_number"
                        id="reference-input"
                        class="form-input"
                        placeholder="e.g. REF-12345"
                        value="<?= oldValue("reference_number") ?>"
                        aria-describedby="reference-error">

                    <p class="field-error" id="reference-error"><?= errorText("reference_number") ?></p>
                </div>

                <!-- Due Date -->
                <div class="form-group">
                    <div class="label-row">
                        <label for="due-date-input" class="form-label">Due Date</label>

                        <div class="label-tools">
                            <span class="optional-badge">Optional</span>

                            <span class="info-wrapper">
                                <button type="button" class="info-button" aria-label="What is due date?">i</button>
                                <span class="field-tooltip" role="tooltip">
                                    Add a date if there is a deadline or a day you need to follow up.
                                </span>
                            </span>
                        </div>
                    </div>

                    <input
                        type="date"
                        name="due_date"
                        id="due-date-input"
                        class="form-input"
                        value="<?= oldValue("due_date") ?>"
                        aria-describedby="due-date-error">

                    <p class="field-error" id="due-date-error"><?= errorText("due_date") ?></p>
                </div>

                <!-- Next Action -->
                <div class="form-group">
                    <div class="label-row">
                        <label for="next-action-input" class="form-label">Next Action</label>

                        <div class="label-tools">
                            <span class="optional-badge">Optional</span>

                            <span class="info-wrapper">
                                <button type="button" class="info-button" aria-label="What is next action?">i</button>
                                <span class="field-tooltip" role="tooltip">
                                    Write the next thing you need to do, such as upload a document, call an office, or wait for a response.
                                </span>
                            </span>
                        </div>
                    </div>

                    <input
                        type="text"
                        name="next_action"
                        id="next-action-input"
                        class="form-input"
                        placeholder="e.g. Upload bank statement"
                        value="<?= oldValue("next_action") ?>"
                        aria-describedby="next-action-error">

                    <p class="field-error" id="next-action-error"><?= errorText("next_action") ?></p>
                </div>

                <!-- Notes -->
                <div class="form-group">
                    <div class="label-row">
                        <label for="notes-input" class="form-label">Notes</label>

                        <div class="label-tools">
                            <span class="optional-badge">Optional</span>

                            <span class="info-wrapper">
                                <button type="button" class="info-button" aria-label="What are notes?">i</button>
                                <span class="field-tooltip" role="tooltip">
                                    Add any extra details that will help you remember what happened or what still needs to happen.
                                </span>
                            </span>
                        </div>
                    </div>

                    <textarea
                        name="notes"
                        id="notes-input"
                        class="form-textarea"
                        rows="5"
                        placeholder="Add any extra details about this case..."
                        aria-describedby="notes-error"><?= oldValue("notes") ?></textarea>

                    <p class="field-error" id="notes-error"><?= errorText("notes") ?></p>
                </div>

                <div class="dialog-actions">
                    <button type="button" class="btn btn-secondary" data-close-case-dialog>
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Create Case
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <script>
        const addCaseDialog = document.getElementById("add-case-dialog");
        const openCaseButtons = document.querySelectorAll("[data-open-case-dialog]");
        const closeCaseButtons = document.querySelectorAll("[data-close-case-dialog]");

        openCaseButtons.forEach((button) => {
            button.addEventListener("click", () => {
                addCaseDialog.showModal();
            });
        });

        closeCaseButtons.forEach((button) => {
            button.addEventListener("click", () => {
                addCaseDialog.close();
            });
        });

        addCaseDialog.addEventListener("click", (event) => {
            if (event.target === addCaseDialog) {
                addCaseDialog.close();
            }
        });

        if (addCaseDialog.dataset.hasErrors === "true") {
            addCaseDialog.showModal();
        }
    </script>

</body>

</html>