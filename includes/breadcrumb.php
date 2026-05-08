<?php

/*
========================================
BREADCRUMB COMPONENT
Reusable breadcrumb system
========================================
*/

$breadcrumb_title =
    $breadcrumb_title ?? "Page";

$breadcrumb_parent =
    $breadcrumb_parent ?? null;

?>


<!-- ======================================
BREADCRUMB SECTION
====================================== -->

<div class="breadcrumb-wrapper mb-3">


<nav aria-label="breadcrumb">

<ol class="breadcrumb">


<!-- Dashboard Home -->

<li class="breadcrumb-item">

<a href="<?php echo BASE_URL; ?>/dashboards/admin/dashboard.php">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

</li>


<?php if ($breadcrumb_parent): ?>

<li class="breadcrumb-item">

<?php echo htmlspecialchars(
    $breadcrumb_parent
); ?>

</li>

<?php endif; ?>


<li class="breadcrumb-item active">

<?php echo htmlspecialchars(
    $breadcrumb_title
); ?>

</li>


</ol>

</nav>


</div>