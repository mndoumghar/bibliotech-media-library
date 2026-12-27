<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/auth.php';
requirePageAuthentication();

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$userName = htmlspecialchars((string) ($_SESSION['user_name'] ?? 'Librarian'), ENT_QUOTES, 'UTF-8');
$userRole = htmlspecialchars(ucfirst((string) ($_SESSION['user_role'] ?? 'librarian')), ENT_QUOTES, 'UTF-8');

$initials = '';
foreach (preg_split('/\\s+/', trim((string) ($_SESSION['user_name'] ?? 'L'))) as $part) {
    if ($part !== '') {
        $initials .= strtoupper(substr($part, 0, 1));
    }
}
$userInitials = htmlspecialchars(substr($initials, 0, 2) ?: 'L', ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8');

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= $csrfToken ?>">
  <meta name="theme-color" content="#1f2937">
  <title>BiblioTech · Library workspace</title>
  <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/volt.css">
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar" id="sidebarMenu" aria-label="Main navigation">
      <div class="sidebar-inner">
        <a class="brand" href="#dashboard" data-page-link="dashboard">
          <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22z"></path><path d="M4 5.5v14A2.5 2.5 0 0 1 6.5 17H20M8 7h8M8 11h7"></path></svg></span>
          <span class="brand-name">Biblio<span>Tech</span></span>
        </a>

        <div class="sidebar-caption">WORKSPACE</div>
        <nav class="nav flex-column sidebar-nav">
          <a class="nav-link active" href="#dashboard" data-page-link="dashboard">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="8" rx="1.5"></rect><rect x="14" y="3" width="7" height="5" rx="1.5"></rect><rect x="14" y="11" width="7" height="10" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect></svg></span><span>Dashboard</span>
          </a>
          <a class="nav-link" href="#books" data-page-link="books">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v18H7.5A2.5 2.5 0 0 0 5 22z"></path><path d="M5 4.5v15A2.5 2.5 0 0 1 7.5 17H20M9 6h7M9 10h7"></path></svg></span><span>Books</span><span class="nav-count" id="booksNavCount">8</span>
          </a>
          <a class="nav-link" href="#members" data-page-link="members">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"></circle><path d="M3 20c.4-3.4 2.5-5.2 6-5.2s5.6 1.8 6 5.2M16 5.2a3.1 3.1 0 0 1 0 5.9M17 15c2.3.3 3.6 1.9 4 4.5"></path></svg></span><span>Members</span>
          </a>
          <a class="nav-link" href="#categories" data-page-link="categories">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M4 4.5A1.5 1.5 0 0 1 5.5 3H20v18H5.5A1.5 1.5 0 0 1 4 19.5z"></path><path d="M4 7h16M8 3v4M12 3v4M8 12h8M8 16h5"></path></svg></span><span>Categories</span>
          </a>
          <a class="nav-link" href="#loans" data-page-link="loans">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M4 5h16M4 12h16M4 19h16"></path><circle cx="8" cy="5" r="1.4"></circle><circle cx="15" cy="12" r="1.4"></circle><circle cx="10" cy="19" r="1.4"></circle></svg></span><span>Loans</span><span class="nav-count nav-count-warm" id="loansNavCount">4</span>
          </a>
        </nav>

        <div class="sidebar-caption sidebar-caption-spaced">ACCOUNT</div>
        <div class="sidebar-account">
          <div class="account-avatar"><?= $userInitials ?></div>
          <div class="account-copy"><strong><?= $userName ?></strong><span><?= $userRole ?></span></div>
          <span class="account-status" title="Preview mode"></span>
        </div>
        <div class="sidebar-bottom-note">BiblioTech <span>·</span> UI preview</div>
      </div>
    </aside>

    <main class="content" id="mainContent">
      <header class="topbar">
        <div class="topbar-left">
          <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Toggle navigation"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
          <div class="breadcrumb-line"><span>Library workspace</span><span class="breadcrumb-separator">/</span><strong id="breadcrumbCurrent">Dashboard</strong></div>
        </div>
        <div class="topbar-right">
          <span class="preview-pill" id="connectionStatus"><span></span> Connecting to MySQL</span>
          <button class="topbar-icon" type="button" aria-label="Notifications" id="notificationButton"><svg viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"></path></svg><i></i></button>
          <div class="topbar-user"><div class="account-avatar top-avatar"><?= $userInitials ?></div><div><strong><?= $userName ?></strong><small><?= $userRole ?></small></div></div>
          <form method="POST" action="/logout.php" class="ms-2">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
            <button class="btn btn-light btn-sm" type="submit">Sign out</button>
          </form>
        </div>
      </header>

      <div class="page-container">
        <div class="preview-alert" role="status"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 11v5M12 8h.01"></path></svg><span><strong>Database-backed catalog:</strong> Books, members, categories and loans load from MySQL. Book, member and loan changes are saved to MySQL. Category management remains a local preview.</span><button type="button" class="alert-close" aria-label="Dismiss" id="dismissAlert">×</button></div>

        <!-- DASHBOARD -->
        <section class="page-view active" data-page="dashboard">
          <div class="page-heading">
            <div><div class="eyebrow">OVERVIEW</div><h1>Dashboard</h1><p>Here’s what’s happening in your library today.</p></div>
            <div class="heading-actions"><span class="date-chip"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18"></path></svg> December 24, 2026</span><button class="btn btn-volt" type="button" data-open-modal="loanModal"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg> New loan</button></div>
          </div>

          <div class="row g-3 stat-grid">
            <div class="col-12 col-sm-6 col-xl"><article class="stat-card"><div class="stat-top"><span class="stat-label">Book titles</span><span class="stat-icon stat-icon-purple"><svg viewBox="0 0 24 24"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v18H7.5A2.5 2.5 0 0 0 5 22z"></path><path d="M5 4.5v15A2.5 2.5 0 0 1 7.5 17H20"></path></svg></span></div><div class="stat-value" id="statBooks">8</div><div class="stat-foot"><span class="stat-foot-dot dot-purple"></span> Catalogued titles</div></article></div>
            <div class="col-12 col-sm-6 col-xl"><article class="stat-card"><div class="stat-top"><span class="stat-label">Members</span><span class="stat-icon stat-icon-blue"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"></circle><path d="M3 20c.4-3.4 2.5-5.2 6-5.2s5.6 1.8 6 5.2M16 5.2a3.1 3.1 0 0 1 0 5.9M17 15c2.3.3 3.6 1.9 4 4.5"></path></svg></span></div><div class="stat-value" id="statMembers">6</div><div class="stat-foot"><span class="stat-foot-dot dot-blue"></span> Registered members</div></article></div>
            <div class="col-12 col-sm-6 col-xl"><article class="stat-card"><div class="stat-top"><span class="stat-label">Categories</span><span class="stat-icon stat-icon-purple"><svg viewBox="0 0 24 24"><path d="M4 5h16M4 12h16M4 19h16"></path><circle cx="8" cy="5" r="1.4"></circle><circle cx="15" cy="12" r="1.4"></circle><circle cx="10" cy="19" r="1.4"></circle></svg></span></div><div class="stat-value" id="statCategories">5</div><div class="stat-foot"><span class="stat-foot-dot dot-purple"></span> Catalog categories</div></article></div>
            <div class="col-12 col-sm-6 col-xl"><article class="stat-card"><div class="stat-top"><span class="stat-label">Active loans</span><span class="stat-icon stat-icon-green"><svg viewBox="0 0 24 24"><path d="M4 5h16M4 12h16M4 19h16"></path><circle cx="8" cy="5" r="1.4"></circle><circle cx="15" cy="12" r="1.4"></circle><circle cx="10" cy="19" r="1.4"></circle></svg></span></div><div class="stat-value" id="statActiveLoans">3</div><div class="stat-foot"><span class="stat-foot-dot dot-green"></span> Currently borrowed</div></article></div>
            <div class="col-12 col-sm-6 col-xl"><article class="stat-card"><div class="stat-top"><span class="stat-label">Overdue loans</span><span class="stat-icon stat-icon-orange"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg></span></div><div class="stat-value" id="statOverdue">1</div><div class="stat-foot"><span class="stat-foot-dot dot-orange"></span> Need follow-up</div></article></div>
          </div>

          <div class="row g-3 dashboard-main-row">
            <div class="col-12 col-xxl-8"><article class="panel-card h-100"><div class="panel-header"><div><h2>Recent loans</h2><p>Latest borrowing activity in your library</p></div><button class="text-link" type="button" data-page-link="loans">View all loans <span>→</span></button></div><div class="table-responsive"><table class="table volt-table mb-0"><thead><tr><th>MEMBER</th><th>BOOK</th><th>ISSUED</th><th>DUE DATE</th><th>STATUS</th></tr></thead><tbody id="recentLoansBody"></tbody></table></div></article></div>
            <div class="col-12 col-xxl-4"><article class="panel-card h-100"><div class="panel-header"><div><h2>Collection snapshot</h2><p>Quick look at the catalog</p></div><span class="mini-icon"><svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg></span></div>
                <div class="collection-total"><strong id="collectionCopies">32</strong><span>Total copies in sample</span></div><div class="collection-bar" role="img" aria-label="Collection availability"><span class="bar-available" data-collection-bar="available" style="width:0%"></span><span class="bar-loaned" data-collection-bar="loaned" style="width:0%"></span><span class="bar-unavailable" data-collection-bar="unavailable" style="width:0%"></span></div><div class="legend-list"><div><span class="legend-dot legend-available"></span>Available <strong id="availableCopies">20</strong></div><div><span class="legend-dot legend-loaned"></span>On loan <strong id="onLoanCopies">4</strong></div><div><span class="legend-dot legend-unavailable"></span>Unavailable <strong id="unavailableCopies">8</strong></div></div><div class="panel-divider"></div><div class="quick-category-title">Popular categories</div><div id="popularCategories" class="popular-categories"></div>
              </article></div>
          </div>
          <div class="row g-3"><div class="col-12 col-xl-7"><article class="panel-card"><div class="panel-header"><div><h2>Library activity</h2><p>Sample circulation overview</p></div><span class="period-label">Last 7 days</span></div><div class="activity-chart" aria-label="Static sample loan activity chart"><div class="chart-y"><span>12</span><span>8</span><span>4</span><span>0</span></div><div class="chart-area"><div class="chart-gridlines"><i></i><i></i><i></i><i></i></div><div class="chart-columns"><div><b style="height:38%"></b><span>Mon</span></div><div><b style="height:56%"></b><span>Tue</span></div><div><b style="height:47%"></b><span>Wed</span></div><div><b style="height:78%"></b><span>Thu</span></div><div><b style="height:63%"></b><span>Fri</span></div><div><b style="height:91%"></b><span>Sat</span></div><div><b style="height:52%"></b><span>Sun</span></div></div></div></div></article></div><div class="col-12 col-xl-5"><article class="panel-card"><div class="panel-header"><div><h2>Needs attention</h2><p>Items that may need your action</p></div></div><div class="attention-item"><span class="attention-icon attention-danger"><svg viewBox="0 0 24 24"><path d="M12 3 2.8 20h18.4L12 3z"></path><path d="M12 9v5M12 17h.01"></path></svg></span><div><strong>Overdue return</strong><p><span id="overdueCount">1</span> loan is past its due date.</p></div><button type="button" class="attention-action" data-page-link="loans">Review</button></div><div class="attention-item"><span class="attention-icon attention-warning"><svg viewBox="0 0 24 24"><path d="M4 5h16M4 12h16M4 19h16"></path><circle cx="8" cy="5" r="1.4"></circle><circle cx="15" cy="12" r="1.4"></circle><circle cx="10" cy="19" r="1.4"></circle></svg></span><div><strong>Low availability</strong><p>Check titles with only one copy left.</p></div><button type="button" class="attention-action" data-page-link="books">Review</button></div></article></div></div>
        </section>

        <!-- BOOKS -->
        <section class="page-view" data-page="books">
          <div class="page-heading"><div><div class="eyebrow">CATALOG</div><h1>Books</h1><p>Manage the titles available in your library.</p></div><div class="heading-actions"><button class="btn btn-volt" type="button" data-open-modal="bookModal"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg> Add book</button></div></div>
          <article class="panel-card"><div class="table-toolbar"><div><h2>Book collection</h2><p><span id="booksCountLabel">0</span> titles in the database</p></div><div class="toolbar-controls"><div class="search-box"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg><input id="booksSearch" type="search" placeholder="Search books..." aria-label="Search books"></div><button type="button" class="filter-button" id="booksReset">Reset</button></div></div><div class="table-responsive"><table class="table volt-table align-middle mb-0"><thead><tr><th>BOOK TITLE</th><th>AUTHOR</th><th>ISBN</th><th>YEAR</th><th>CATEGORY</th><th>COPIES</th><th>AVAILABLE</th><th class="text-end">ACTION</th></tr></thead><tbody id="booksTableBody"></tbody></table></div><div class="table-foot"><span id="booksVisibleLabel">Loading books...</span><span id="booksSourceLabel">Connecting to MySQL...</span></div></article>
        </section>

        <!-- MEMBERS -->
        <section class="page-view" data-page="members">
          <div class="page-heading"><div><div class="eyebrow">PEOPLE</div><h1>Members</h1><p>Keep member information organized and up to date.</p></div><div class="heading-actions"><button class="btn btn-volt" type="button" data-open-modal="memberModal"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg> Add member</button></div></div>
          <article class="panel-card"><div class="table-toolbar"><div><h2>Registered members</h2><p><span id="membersCountLabel">6</span> members in this preview</p></div><div class="toolbar-controls"><div class="search-box"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg><input id="membersSearch" type="search" placeholder="Search members..." aria-label="Search members"></div><button type="button" class="filter-button" id="membersReset">Reset</button></div></div><div class="table-responsive"><table class="table volt-table align-middle mb-0"><thead><tr><th>MEMBER</th><th>EMAIL</th><th>PHONE</th><th>REGISTERED</th><th>STATUS</th><th class="text-end">ACTION</th></tr></thead><tbody id="membersTableBody"></tbody></table></div><div class="table-foot"><span id="membersVisibleLabel">Loading members...</span><span id="membersSourceLabel">Loading from MySQL...</span></div></article>
        </section>

        <!-- CATEGORIES -->
        <section class="page-view" data-page="categories">
          <div class="page-heading"><div><div class="eyebrow">ORGANIZATION</div><h1>Categories</h1><p>Browse and organize the library collection.</p></div><div class="heading-actions"><button class="btn btn-volt" type="button" data-open-modal="categoryModal"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg> Add category</button></div></div>
          <div class="category-summary" id="categorySummary"></div>
          <article class="panel-card"><div class="table-toolbar"><div><h2>All categories</h2><p>Classification used across the book catalog</p></div><div class="toolbar-controls"><div class="search-box"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg><input id="categoriesSearch" type="search" placeholder="Search categories..." aria-label="Search categories"></div><button type="button" class="filter-button" id="categoriesReset">Reset</button></div></div><div class="table-responsive"><table class="table volt-table align-middle mb-0"><thead><tr><th>CATEGORY</th><th>DESCRIPTION</th><th>BOOK TITLES</th><th class="text-end">ACTION</th></tr></thead><tbody id="categoriesTableBody"></tbody></table></div><div class="table-foot"><span id="categoriesVisibleLabel">Loading categories...</span><span id="categoriesSourceLabel">Loading from MySQL...</span></div></article>
        </section>

        <!-- LOANS -->
        <section class="page-view" data-page="loans">
          <div class="page-heading"><div><div class="eyebrow">CIRCULATION</div><h1>Loans</h1><p>Track borrowed books, due dates and returns.</p></div><div class="heading-actions"><button class="btn btn-volt" type="button" data-open-modal="loanModal"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg> New loan</button></div></div>
          <div class="loan-summary-row"><div class="loan-summary-card"><span class="loan-summary-icon summary-blue"><svg viewBox="0 0 24 24"><path d="M4 5h16M4 12h16M4 19h16"></path></svg></span><div><strong id="loanActiveSummary">3</strong><span>Active loans</span></div></div><div class="loan-summary-card"><span class="loan-summary-icon summary-orange"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg></span><div><strong id="loanOverdueSummary">1</strong><span>Overdue</span></div></div><div class="loan-summary-card"><span class="loan-summary-icon summary-green"><svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"></path></svg></span><div><strong id="loanReturnedSummary">3</strong><span>Returned</span></div></div></div>
          <article class="panel-card"><div class="table-toolbar"><div><h2>Loan register</h2><p>All borrowing records from the database</p></div><div class="toolbar-controls"><div class="search-box"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg><input id="loansSearch" type="search" placeholder="Search loans..." aria-label="Search loans"></div><button type="button" class="filter-button" id="loansReset">Reset</button></div></div><div class="table-responsive"><table class="table volt-table align-middle mb-0"><thead><tr><th>MEMBER</th><th>BOOK</th><th>LOAN DATE</th><th>DUE DATE</th><th>RETURNED</th><th>STATUS</th><th class="text-end">ACTION</th></tr></thead><tbody id="loansTableBody"></tbody></table></div><div class="table-foot"><span id="loansVisibleLabel">Loading loans...</span><span id="loansSourceLabel">Loading from MySQL...</span></div></article>
        </section>

        <footer class="page-footer"><span>© 2026 <strong>BiblioTech</strong> · Media Library Management</span><span>Frontend preview built with Volt UI and Bootstrap 5</span></footer>
      </div>
    </main>
  </div>

  <!-- BOOK MODAL -->
  <div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="bookModalLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content volt-modal"><div class="modal-header"><div><div class="eyebrow">CATALOG</div><h2 class="modal-title" id="bookModalLabel">Add a book</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><form id="bookForm"><div class="modal-body"><div class="row g-3">
  <div class="col-md-7"><label class="form-label" for="bookTitle">Book title</label><input class="form-control" id="bookTitle" required maxlength="255" placeholder="e.g. The Pragmatic Programmer"></div>
  <div class="col-md-5"><label class="form-label" for="bookAuthor">Author</label><input class="form-control" id="bookAuthor" required maxlength="150" placeholder="Author name"></div>
  <div class="col-md-6"><label class="form-label" for="bookIsbn">ISBN</label><input class="form-control" id="bookIsbn" required maxlength="20" placeholder="9780132350884"></div>
  <div class="col-md-6"><label class="form-label" for="bookYear">Publication year</label><input class="form-control" id="bookYear" type="number" min="1" max="9999" placeholder="2024"></div>
  <div class="col-md-6"><label class="form-label" for="bookCopies">Total copies</label><input class="form-control" id="bookCopies" type="number" min="1" max="65535" value="1" required></div>
  <div class="col-md-6"><label class="form-label" for="bookCategory">Category</label><select class="form-select" id="bookCategory" multiple size="4" aria-describedby="bookCategoryHelp"></select></div>
  <div class="col-12"><p class="form-hint mb-0" id="bookCategoryHelp">Select one or more categories. Available copies are calculated from active database loans.</p></div>
</div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-volt" id="bookSubmitButton" type="submit">Create book</button></div></form></div></div></div>

  <!-- MEMBER MODAL -->
  <div class="modal fade" id="memberModal" tabindex="-1" aria-labelledby="memberModalLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content volt-modal"><div class="modal-header"><div><div class="eyebrow">PEOPLE</div><h2 class="modal-title" id="memberModalLabel">Add a member</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><form id="memberForm"><div class="modal-body"><div class="row g-3"><div class="col-sm-6"><label class="form-label" for="memberFirst">First name</label><input class="form-control" id="memberFirst" required maxlength="80"></div><div class="col-sm-6"><label class="form-label" for="memberLast">Last name</label><input class="form-control" id="memberLast" required maxlength="80"></div><div class="col-12"><label class="form-label" for="memberEmail">Email</label><input class="form-control" id="memberEmail" type="email" required maxlength="254"></div><div class="col-12"><label class="form-label" for="memberPhone">Phone</label><input class="form-control" id="memberPhone" maxlength="30" placeholder="+212 ..."></div><div class="col-12"><label class="form-label" for="memberStatus">Status</label><select class="form-select" id="memberStatus" required><option value="active">Active</option><option value="suspended">Suspended</option></select></div></div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-volt" id="memberSubmitButton" type="submit">Create member</button></div></form></div></div></div>

  <!-- CATEGORY MODAL -->
  <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content volt-modal"><div class="modal-header"><div><div class="eyebrow">ORGANIZATION</div><h2 class="modal-title" id="categoryModalLabel">Add a category</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><form id="categoryForm"><div class="modal-body"><div class="mb-3"><label class="form-label" for="categoryLabel">Label</label><input class="form-control" id="categoryLabel" required maxlength="80"></div><div><label class="form-label" for="categoryDescription">Description</label><textarea class="form-control" id="categoryDescription" rows="3" maxlength="255"></textarea></div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-volt" type="submit">Add category</button></div></form></div></div></div>

  <!-- LOAN MODAL -->
  <div class="modal fade" id="loanModal" tabindex="-1" aria-labelledby="loanModalLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content volt-modal"><div class="modal-header"><div><div class="eyebrow">CIRCULATION</div><h2 class="modal-title" id="loanModalLabel">Create a loan</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><form id="loanForm"><div class="modal-body"><div class="mb-3"><label class="form-label" for="loanMember">Member</label><select class="form-select" id="loanMember" required></select></div><div class="mb-3"><label class="form-label" for="loanBook">Book</label><select class="form-select" id="loanBook" required></select></div><div><label class="form-label" for="loanDue">Expected return date</label><input class="form-control" id="loanDue" type="date" readonly></div><p class="form-hint mt-3 mb-0">The expected return date is calculated as 14 days from the loan date. Available copies are checked before saving.</p></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-volt" type="submit">Create loan</button></div></form></div></div></div>

  <div class="toast-container position-fixed bottom-0 end-0 p-3"><div id="demoToast" class="toast border-0 shadow" role="status" aria-live="polite" aria-atomic="true"><div class="d-flex"><div class="toast-body" id="toastMessage">Updated in preview.</div><button type="button" class="btn-close me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div></div></div>

  <script src="assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
  <script type="module" src="assets/js/app.js"></script>
</body>
</html>
