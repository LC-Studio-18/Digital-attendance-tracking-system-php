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
require_once __DIR__ . '/../../includes/department-options.php';

// Prevent browsers from displaying cached administrator content.
sendNoCacheHeaders();

// Only authenticated administrators may access this page.
requireAdmin();

$profileName = trim((string) ($_SESSION['name'] ?? ''));
if ($profileName === '') {
    $profileName = 'Admin';
}
$profileParts = preg_split('/\s+/', $profileName) ?: [];
$profileInitials = strtoupper(
    substr($profileParts[0] ?? '', 0, 1)
    . substr($profileParts[count($profileParts) - 1] ?? '', 0, 1)
);

// Configure the shared navigation for the Staff Directory page.
$navigationConfig = [
    'role' => $_SESSION['role'],
    'active' => 'staff',
    'profile' => [
        'initials' => $profileInitials,
        'name' => $profileName,
        'access_label' => 'Admin Access',
        'user_role' => 'Admin',
        'organisation' => 'Life Choices Lansdowne',
        'status' => 'Live',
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
    <link rel="stylesheet" href="assets/css/layout.css?v=<?php echo filemtime(__DIR__ . '/../../assets/css/layout.css'); ?>">
    <link rel="stylesheet" href="assets/css/component.css">
    <link rel="stylesheet" href="assets/css/navigation.css">

    <!-- Load the styles dedicated to the Staff Directory page. -->
    <link rel="stylesheet" href="assets/css/pages/staff-directory.css?v=<?php echo filemtime(__DIR__ . '/../../assets/css/pages/staff-directory.css'); ?>">
    <link rel="stylesheet" href="assets/css/department-dropdown.css?v=<?php echo filemtime(__DIR__ . '/../../assets/css/department-dropdown.css'); ?>">

    <!-- S2-19a: Add Employee modal and Deactivate button styles. -->
    <link rel="stylesheet" href="assets/css/pages/add-employee-modal.css">
    <link rel="stylesheet" href="assets/css/pages/deactivate-button.css?v=<?php echo filemtime(__DIR__ . '/../../assets/css/pages/deactivate-button.css'); ?>">
</head>

<body>

    <!-- Reuse the shared application header. -->
    <?php include __DIR__ . '/../../includes/header.php'; ?>

    <!-- Reuse the shared navigation with Staff Directory selected. -->
    <?php include __DIR__ . '/../../includes/navigation.php'; ?>

    <main class="page-content staff-directory">

        <!-- Page heading and breadcrumb. -->
        <section class="staff-directory__heading" aria-labelledby="staff-directory-title">

            <div class="staff-directory__heading-text">
                <nav class="staff-directory__breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="dashboard-admin.php">Workspace</a></li>
                        <li class="staff-directory__breadcrumb-separator" aria-hidden="true">/</li>
                        <li aria-current="page">Staff Directory</li>
                    </ol>
                </nav>
                <div class="staff-directory__heading-divider" aria-hidden="true"></div>
                <p>Your Workspace's Staff Directory</p>
                <h1 id="staff-directory-title">Life Choices Academy Employees</h1>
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

                <div class="staff-directory__filters" role="search" aria-label="Search and filter staff members">
                    <label class="staff-directory__search">
                        <span class="staff-directory__visually-hidden">Search by name or staff ID</span>
                        <input
                            id="staff-search"
                            type="search"
                            placeholder="Search by Name or Staff ID"
                            autocomplete="off"
                            disabled>
                    </label>

                    <div class="staff-directory__department">
                        <label class="staff-directory__visually-hidden" for="department-filter">
                            Filter by department
                        </label>
                        <select
                            id="department-filter"
                            class="department-dropdown-select"
                            data-department-dropdown
                            disabled>
                            <option value="">All Departments</option>
                            <?php foreach ($departmentOptions as $department): ?>
                                <option value="<?php echo htmlspecialchars($department, ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($department, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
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
                            <th scope="col">Profile</th>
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

    <div
        class="staff-delete-modal"
        id="staff-delete-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="staff-delete-title"
        aria-describedby="staff-delete-description"
        hidden>
        <div class="staff-delete-modal__card">
            <h2 id="staff-delete-title">Delete staff account?</h2>
            <p id="staff-delete-description">
                This permanently deletes the inactive account. This action cannot be undone.
            </p>
            <p class="staff-delete-modal__name" id="staff-delete-name"></p>
            <div class="staff-delete-modal__actions">
                <button type="button" class="staff-delete-modal__cancel" data-delete-cancel>
                    Cancel
                </button>
                <button type="button" class="staff-delete-modal__confirm" data-delete-confirm>
                    Delete Account
                </button>
            </div>
        </div>
    </div>

    <!-- Reuse the shared application footer. -->
    <?php include __DIR__ . '/../../includes/footer.php'; ?>

    <!-- Load shared navigation behaviour. -->
    <script src="assets/js/pages/navigation.js"></script>

    <!-- Enhance native department fields with the shared Figma-style dropdown. -->
    <script src="assets/js/components/department-dropdown.js?v=<?php echo filemtime(__DIR__ . '/../../assets/js/components/department-dropdown.js'); ?>" defer></script>

    <!-- Load Staff Directory data and page behaviour. -->
    <script src="assets/js/pages/staff-directory.js?v=<?php echo filemtime(__DIR__ . '/../../assets/js/pages/staff-directory.js'); ?>" defer></script>

    <!-- S2-19a: modal, validation, create and deactivate behaviour (Anela). -->
    <script src="assets/js/pages/admin-staff.js?v=<?php echo filemtime(__DIR__ . '/../../assets/js/pages/admin-staff.js'); ?>" defer></script>

</body>

</html>
