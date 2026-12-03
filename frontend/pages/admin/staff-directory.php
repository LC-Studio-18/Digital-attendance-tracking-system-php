<?php

declare(strict_types=1);

/*
 * Staff Directory page — S2-19c.
 *
 * This page is restricted to administrators using the shared S2-06 guard.
 * The shared header, navigation and footer are reused rather than duplicated.
 */

// Load the application configuration and authentication helpers.
require_once __DIR__ . '/../../../backend/config/config.php';
require_once __DIR__ . '/../../../backend/includes/session.php';
require_once __DIR__ . '/../../../backend/includes/functions.php';

// Prevent browsers from displaying cached administrator content.
sendNoCacheHeaders();

// Only authenticated administrators may access this page.
requireAdmin();

// Configure the shared navigation for the Staff Directory page.
$navigationConfig = [
    'role' => $_SESSION['role'],
    'active' => 'staff',
    'links' => [
        'dashboard' => 'index.php',
        'staff' => 'pages/admin/staff-directory.php',
        'logout' => 'logout.php',
    ],
];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <!-- Ensure the page works on desktop and mobile screens. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Staff Directory - LC Attends</title>

    <!--
        The page is nested inside frontend/pages/admin/.
        This base path allows shared components to resolve frontend assets
        and links correctly without modifying shared layout files.
    -->
    <base href="../../">

    <!-- Load the existing shared application stylesheets. -->
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/component.css">

    <!-- Load the styles dedicated to the Staff Directory page. -->
    <link rel="stylesheet" href="assets/css/pages/staff-directory.css">

    <!-- S2-19a: Add Employee modal and Deactivate button styles. -->
    <link rel="stylesheet" href="assets/css/pages/add-employee-modal.css">
    <link rel="stylesheet" href="assets/css/pages/deactivate-button.css">
</head>

<body>

    <!-- Reuse the shared application header. -->
    <?php include __DIR__ . '/../../includes/header.php'; ?>

    <!-- Reuse the shared navigation with Staff Directory selected. -->
    <?php include __DIR__ . '/../../includes/navigation.php'; ?>

    <main class="page-content staff-directory">

        <!-- Page heading and action button. -->
        <section class="staff-directory__heading" aria-labelledby="staff-directory-title">

            <div class="staff-directory__heading-text">
                <h1 id="staff-directory-title">Staff Directory</h1>

                <p>
                    View and manage the staff members registered in the system.
                </p>
            </div>

            <!--
                S2-19c owns this button and its ID hook.
                The Add Employee modal and submission are handled by S2-19a/S2-19b.
            -->
            <div class="staff-directory__actions">
                <button
                    type="button"
                    id="add-employee-btn"
                    class="staff-directory__add-button">
                    + Add Employee
                </button>
            </div>

        </section>

        <!-- Staff roster section. -->
        <section class="staff-directory__content" aria-labelledby="staff-list-title">

            <div class="staff-directory__table-heading">
                <div>
                    <h2 id="staff-list-title">All Staff Members</h2>

                    <!-- JavaScript updates this count after loading the roster. -->
                    <p id="staff-count" aria-live="polite">
                        Loading staff members...
                    </p>
                </div>
            </div>

            <!--
                JavaScript displays loading, empty and error messages here.
                The live region announces updates to assistive technology.
            -->
            <div
                id="staff-directory-feedback"
                class="staff-directory__feedback"
                role="status"
                aria-live="polite">
                Loading staff members...
            </div>

            <!--
                The table wrapper allows horizontal scrolling on small screens.
                JavaScript inserts escaped staff values into the table body.
            -->
            <div
                class="staff-directory__table-wrapper"
                id="staff-directory-table-wrapper"
                hidden>

                <table class="staff-directory__table">

                    <thead>
                        <tr>
                            <th scope="col">Employee ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Department</th>
                            <th scope="col">Role</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>

                    <!-- Staff records are inserted here by JavaScript. -->
                    <tbody id="staff-directory-table-body">
                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- S2-19a: Add Employee modal (hidden until the button opens it). -->
    <?php include __DIR__ . '/../../includes/add-employee-modal.php'; ?>

    <!-- Reuse the shared application footer. -->
    <?php include __DIR__ . '/../../includes/footer.php'; ?>

    <!-- Load shared navigation behaviour. -->
    <script src="assets/js/navigation.js"></script>

    <!-- Load Staff Directory data and page behaviour. -->
    <script src="assets/js/pages/staff-directory.js" defer></script>

    <!-- S2-19a: modal, validation, create and deactivate behaviour (Anela). -->
    <script src="assets/js/pages/admin-staff.js" defer></script>

</body>

</html>
