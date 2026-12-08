<?php

/**
 * Reusable navigation component.
 *
 * Expects $navigationConfig['role'] to be one of the backend roles
 * ('admin', 'manager' or 'staff'), taken from $_SESSION['role'].
 * Any other role renders no navigation.
 *
 * Optional config: active (defaults to dashboard), links (overrides the
 * default page links below), profile (initials, name, access_label,
 * user_role, organisation, status).
 * Missing profile values fall back to placeholders.
 */

$navigationConfig = $navigationConfig ?? [];

$role = $navigationConfig['role'] ?? '';
$activePage = $navigationConfig['active'] ?? 'dashboard';
$profile = $navigationConfig['profile'] ?? [];

if (!in_array($role, ['admin', 'manager', 'staff'], true)) {
  return;
}

$defaultLinksByRole = [
  'admin' => [
    'dashboard' => 'dashboard-admin.php',
    'clock_in' => 'pages/clock-in.php',
    'clock_out' => 'pages/clock-out.php',
    'attendance' => 'pages/admin/attendance-log.php',
    'staff' => 'pages/admin/staff-directory.php',
    'add_employee' => 'pages/admin/staff-directory.php#add-employee-modal',
    'logout' => 'logout.php',
  ],
  'manager' => [
    'dashboard' => 'pages/staff/dashboard.php',
    'clock_in' => 'pages/clock-in.php',
    'clock_out' => 'pages/clock-out.php',
    'attendance' => 'pages/staff/attendance-log.php',
    'logout' => 'logout.php',
  ],
  'staff' => [
    'dashboard' => 'pages/staff/dashboard.php',
    'clock_in' => 'pages/clock-in.php',
    'clock_out' => 'pages/clock-out.php',
    'attendance' => 'pages/staff/attendance-log.php',
    'logout' => 'logout.php',
  ],
];

$links = array_merge($defaultLinksByRole[$role], $navigationConfig['links'] ?? []);

$escapeNavigation = static function ($value): string {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$navigationIcons = [
  'dashboard' => 'assets/images/DashIcon.svg',
  'clock_in' => 'assets/images/NavIcon.svg',
  'clock_out' => 'assets/images/NavIcon.svg',
  'attendance' => 'assets/images/NavIcon.svg',
  'staff' => 'assets/images/StaffIcon.svg',
  'logout' => 'assets/images/LogIcon.svg',
];

$navigationItems = [
  'admin' => [
    'dashboard' => 'Dashboard',
    'clock_in' => 'Clock In',
    'clock_out' => 'Clock Out',
    'attendance' => 'Attendance Log',
    'staff' => 'Staff Directory',
    'add_employee' => 'Add Employee',
  ],
  'manager' => [
    'dashboard' => 'Dashboard',
    'clock_in' => 'Clock In',
    'clock_out' => 'Clock Out',
    'attendance' => 'Attendance Log',
  ],
  'staff' => [
    'dashboard' => 'Dashboard',
    'clock_in' => 'Clock In',
    'clock_out' => 'Clock Out',
    'attendance' => 'Attendance Log',
  ],
];

$availableItems = [];

foreach ($navigationItems[$role] as $key => $label) {
  if (!empty($links[$key])) {
    $availableItems[$key] = [
      'label' => $label,
      'url' => $links[$key],
      'icon' => $navigationIcons[$key] ?? '',
    ];
  }
}

// Placeholder profile details until real login data is passed in.
$placeholderInitials = ['admin' => 'AM', 'manager' => 'MN', 'staff' => 'SN'];
$placeholderNames = [
  'admin' => 'Admin Name',
  'manager' => 'Manager Name',
  'staff' => 'Staff Name',
];

$sessionName = trim((string) ($_SESSION['name'] ?? $_SESSION['staff_name'] ?? ''));
$derivedParts = preg_split('/\s+/', $sessionName) ?: [];
$derivedInitials = strtoupper(
  substr($derivedParts[0] ?? '', 0, 1)
  . substr($derivedParts[count($derivedParts) - 1] ?? '', 0, 1)
);

$initials = $profile['initials'] ?? ($derivedInitials !== '' ? $derivedInitials : $placeholderInitials[$role]);
$name = $profile['name'] ?? ($sessionName !== '' ? $sessionName : $placeholderNames[$role]);
$accessLabel = $profile['access_label'] ?? (ucfirst($role) . ' Access');
$userRole = $profile['user_role'] ?? ucfirst($role);
$organisation = $profile['organisation'] ?? 'Location';
$status = $profile['status'] ?? 'Live';

?>

<div class="app-navigation app-navigation--<?php echo $escapeNavigation($role); ?>">

  <!-- Mobile profile control -->
  <div class="mobile-profile">

    <button
      type="button"
      class="mobile-profile__toggle"
      data-profile-toggle
      aria-expanded="false"
      aria-controls="profile-dropdown"
      aria-label="Open profile menu">

      <span class="mobile-profile__initials">
        <?php echo $escapeNavigation($initials); ?>
      </span>
    </button>

    <!-- Mobile profile dropdown -->
    <div
      class="profile-dropdown"
      id="profile-dropdown"
      data-profile-dropdown
      hidden>

      <section class="sidebar__access-card">

        <span class="sidebar__access-badge">
          <?php echo $escapeNavigation($accessLabel); ?>
        </span>

        <span class="sidebar__access-role">
          <?php echo $escapeNavigation(ucfirst($role)); ?>
        </span>

        <?php if ($organisation !== ''): ?>
          <span class="sidebar__organisation">
            <?php echo $escapeNavigation($organisation); ?>
          </span>
        <?php endif; ?>

        <?php if ($status !== ''): ?>
          <span class="sidebar__status">
            <span class="sidebar__status-dot"></span>
            <?php echo $escapeNavigation($status); ?>
          </span>
        <?php endif; ?>

      </section>

      <!-- Mobile Add Employee: admin only -->
      <?php if ($role === 'admin' && !empty($links['add_employee'])): ?>
        <a
          href="<?php echo $escapeNavigation($links['add_employee']); ?>"
          class="sidebar__link sidebar__link--add_employee"
          data-add-employee-open>

          <svg
            class="navigation-icon navigation-icon--document"
            viewBox="0 0 16 16"
            fill="none"
            aria-hidden="true">
            <path d="M4 1.5h5l3 3v10H4z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M9 1.5v3h3M6 8h4M6 10.5h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
          </svg>

          <span class="sidebar__label">Add Employee</span>

        </a>
      <?php endif; ?>

      <section class="sidebar__user-card">

        <span class="sidebar__user-initials">
          <?php echo $escapeNavigation($initials); ?>
        </span>

        <span class="sidebar__user-details">
          <span class="sidebar__user-name">
            <?php echo $escapeNavigation($name); ?>
          </span>

          <span class="sidebar__user-role">
            <?php echo $escapeNavigation($userRole); ?>
          </span>
        </span>

      </section>

      <?php if (!empty($links['logout'])): ?>
        <a
          href="<?php echo $escapeNavigation($links['logout']); ?>"
          class="profile-dropdown__logout"
          data-logout>

          <img
            src="<?php echo $escapeNavigation($navigationIcons['logout']); ?>"
            alt=""
            aria-hidden="true"
            class="navigation-icon navigation-icon--logout">

          <span>LOGOUT</span>
        </a>
      <?php endif; ?>

    </div>
  </div>

  <!-- Desktop sidebar -->
  <aside class="sidebar" aria-label="Main navigation">

    <!-- Sidebar branding -->
    <a href="<?php echo $escapeNavigation($links['dashboard']); ?>" class="sidebar__brand" aria-label="LC Attends home">

      <img
        src="assets/images/LCLogo.svg"
        alt=""
        class="sidebar__logo">

      <img
        src="assets/images/LCAttends.svg"
        alt="LC Attends"
        class="sidebar__wordmark">

    </a>

    <!-- Desktop navigation links -->
    <nav class="sidebar__nav">

      <?php foreach ($availableItems as $key => $item): ?>

        <a
          href="<?php echo $escapeNavigation($item['url']); ?>"
          class="sidebar__link sidebar__link--<?php echo $escapeNavigation($key); ?><?php echo $activePage === $key ? ' sidebar__link--active' : ''; ?>"
          <?php echo $key === 'add_employee' ? 'id="add-employee-btn" data-add-employee-open' : ''; ?>
          <?php echo $activePage === $key ? 'aria-current="page"' : ''; ?>>

          <?php if ($key === 'add_employee'): ?>

            <svg
              class="navigation-icon navigation-icon--document"
              viewBox="0 0 16 16"
              fill="none"
              aria-hidden="true">
              <path d="M4 1.5h5l3 3v10H4z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
              <path d="M9 1.5v3h3M6 8h4M6 10.5h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>

          <?php elseif (!empty($item['icon'])): ?>

            <img
              src="<?php echo $escapeNavigation($item['icon']); ?>"
              alt=""
              aria-hidden="true"
              class="navigation-icon">

          <?php endif; ?>

          <span class="sidebar__label">
            <?php echo $escapeNavigation($item['label']); ?>
          </span>

        </a>

      <?php endforeach; ?>

    </nav>

    <!-- Access information card -->
    <section class="sidebar__access-card">

      <span class="sidebar__access-badge">
        <?php echo $escapeNavigation($accessLabel); ?>
      </span>

      <span class="sidebar__access-role">
        <?php echo $escapeNavigation(ucfirst($role)); ?>
      </span>

      <?php if ($organisation !== ''): ?>
        <span class="sidebar__organisation">
          <?php echo $escapeNavigation($organisation); ?>
        </span>
      <?php endif; ?>

      <?php if ($status !== ''): ?>
        <span class="sidebar__status">
          <span class="sidebar__status-dot"></span>
          <?php echo $escapeNavigation($status); ?>
        </span>
      <?php endif; ?>

    </section>

    <!-- User information card -->
    <section class="sidebar__user-card">

      <span class="sidebar__user-initials">
        <?php echo $escapeNavigation($initials); ?>
      </span>

      <span class="sidebar__user-details">
        <span class="sidebar__user-name">
          <?php echo $escapeNavigation($name); ?>
        </span>

        <span class="sidebar__user-role">
          <?php echo $escapeNavigation($userRole); ?>
        </span>
      </span>

    </section>

    <!-- Desktop logout -->
    <?php if (!empty($links['logout'])): ?>

      <a
        href="<?php echo $escapeNavigation($links['logout']); ?>"
        class="sidebar__logout"
        data-logout>

        <img
          src="<?php echo $escapeNavigation($navigationIcons['logout']); ?>"
          alt=""
          aria-hidden="true"
          class="navigation-icon navigation-icon--logout">

        <span>LOGOUT</span>

      </a>

    <?php endif; ?>

  </aside>

  <!-- Mobile bottom navigation: icons only -->
  <nav class="bottom-navigation" aria-label="Mobile navigation">

    <?php
    $mobileItems = $role === 'admin'
      ? ['dashboard', 'clock_in', 'clock_out', 'attendance', 'staff']
      : ['dashboard', 'clock_in', 'clock_out', 'attendance'];
    ?>

    <?php foreach ($mobileItems as $key): ?>

      <?php if (isset($availableItems[$key])): ?>

        <a
          href="<?php echo $escapeNavigation($availableItems[$key]['url']); ?>"
          class="bottom-navigation__link<?php echo $activePage === $key ? ' bottom-navigation__link--active' : ''; ?>"
          aria-label="<?php echo $escapeNavigation($availableItems[$key]['label']); ?>"
          <?php echo $activePage === $key ? 'aria-current="page"' : ''; ?>>

          <img
            src="<?php echo $escapeNavigation($availableItems[$key]['icon']); ?>"
            alt=""
            aria-hidden="true"
            class="navigation-icon">

        </a>

      <?php endif; ?>

    <?php endforeach; ?>

  </nav>

</div>