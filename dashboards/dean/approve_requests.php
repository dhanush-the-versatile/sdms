<?php

require_once "../../includes/role_check.php";
checkRole(['Dean']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE CONFIGURATION
====================================== */

$page_title = "Approve Requests";

$breadcrumb_title = "Approve Requests";


/* ======================================
LOAD BREADCRUMB
====================================== */

require_once "../../includes/breadcrumb.php";


/* ======================================
FETCH DEAN REQUESTS
====================================== */

$tickets = [];

try {

    $response = callAPI(

        FETCH_API,
        "GET",
        [
            "action" => "fetch_dean_pending"
        ]

    );


    if (

        isset($response['status']) &&
        $response['status'] === "success"

    ) {

        $tickets =
            $response['tickets'] ?? [];

    }

}

catch (Exception $e) {

    $tickets = [];

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/dean/assets/dean.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/hod.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/approve_requests.css">


<div class="container-fluid py-4 approve-requests-page">


    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <div>

            <h2 class="dashboard-title">

                <i class="fa-solid fa-user-check"></i>

                Dean Approval Queue

            </h2>

            <p class="dashboard-subtitle">

                Review and process Dean-routed
                institutional activity requests.

            </p>

        </div>

    </div>



    <!-- ======================================
    REQUEST TABLE
    ====================================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-body">


            <!-- HEADER -->

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h5 class="mb-0">

                    Pending Dean Requests

                </h5>

                <span class="badge bg-primary px-3 py-2">

                    Total Requests:
                    <?php echo count($tickets); ?>

                </span>

            </div>



            <!-- TABLE -->

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">

                                #

                            </th>

                            <th>

                                Student / Faculty

                            </th>

                            <th>

                                Activity

                            </th>

                            <th>

                                Event Name

                            </th>

                            <th>

                                Organization

                            </th>

                            <th>

                                Department

                            </th>

                            <th>

                                Duration

                            </th>

                            <th>

                                Status

                            </th>


                            <th>
                                Proof
                            </th>

                            <th width="100">

                                Action

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!empty($tickets)): ?>

                            <?php

                            $count = 1;

                            foreach ($tickets as $ticket):


                                $student =
                                    $ticket['student_name'] ?? '-';

                                $event =
                                    $ticket['event_name'] ?? '-';

                                $type =
                                    $ticket['event_type'] ?? '-';

                                $college =
                                    $ticket['college_name'] ?? '-';

                                $department =
                                    $ticket['dept_name'] ?? '-';

                                $status =
                                    $ticket['status'] ?? '-';


                                $start =
                                    !empty($ticket['start_date'])
                                    ? date(
                                        "d M Y",
                                        strtotime($ticket['start_date'])
                                    )
                                    : "-";


                                $end =
                                    !empty($ticket['end_date'])
                                    ? date(
                                        "d M Y",
                                        strtotime($ticket['end_date'])
                                    )
                                    : "-";

                            ?>

                            <tr>


                                <!-- SERIAL -->

                                <td>

                                    <strong>

                                        <?php echo $count++; ?>

                                    </strong>

                                </td>



                                <!-- USER -->

                                <td>

                                    <a href="student_history.php?user_id=<?php echo urlencode($ticket['user_id']); ?>"
                                    class="fw-semibold text-decoration-none">

                                        <i class="fa-solid fa-user me-1"></i>

                                        <?php echo htmlspecialchars($student); ?>

                                    </a>

                                </td>



                                <!-- ACTIVITY -->

                                <td>

                                    <span class="badge bg-info text-dark px-3 py-2">

                                        <?php echo htmlspecialchars($type); ?>

                                    </span>

                                </td>



                                <!-- EVENT -->

                                <td>

                                    <div class="fw-semibold">

                                        <?php echo htmlspecialchars($event); ?>

                                    </div>

                                </td>



                                <!-- ORGANIZATION -->

                                <td>

                                    <?php echo htmlspecialchars($college); ?>

                                </td>



                                <!-- DEPARTMENT -->

                                <td>

                                    <?php echo htmlspecialchars($department); ?>

                                </td>



                                <!-- DURATION -->

                                <td>

                                    <small class="text-muted">

                                        <?php echo $start; ?>

                                        <br>

                                        to

                                        <br>

                                        <?php echo $end; ?>

                                    </small>

                                </td>



                                <!-- STATUS -->

                                <td>

                                    <span class="badge bg-warning text-dark px-3 py-2">

                                        <?php echo htmlspecialchars($status); ?>

                                    </span>

                                </td>

                                <!-- PROOF FILE -->

<td>

    <?php if (!empty($ticket['proof_file'])): ?>

        <a href="<?php echo BASE_URL; ?>/<?php echo urlencode($ticket['proof_file']); ?>"
        target="_blank"
        class="btn btn-sm btn-outline-primary">

            <i class="fa-solid fa-file-arrow-up me-1"></i>

            View

        </a>

    <?php else: ?>

        <span class="text-muted small">

            No File

        </span>

    <?php endif; ?>

</td>



                                <!-- ACTION -->

                                <td>

                                    <button

                                        class="btn btn-primary btn-sm"

                                        data-bs-toggle="modal"

                                        data-bs-target="#ticketModal<?php echo $ticket['ticket_id']; ?>">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                </td>

                            </tr>



                            <!-- ======================================
                            REVIEW MODAL
                            ====================================== -->

                            <div class="modal fade"
                            id="ticketModal<?php echo $ticket['ticket_id']; ?>"
                            tabindex="-1">

                                <div class="modal-dialog modal-lg modal-dialog-centered">

                                    <div class="modal-content border-0 shadow-lg">


                                        <!-- FORM -->

                                        <form method="POST"
                                        action="<?php echo BASE_URL; ?>/dashboards/dean/process_action.php">


                                            <!-- HEADER -->

                                            <div class="modal-header">

                                                <h5 class="modal-title">

                                                    <i class="fa-solid fa-file-circle-check me-2"></i>

                                                    Review Activity Request

                                                </h5>

                                                <button
                                                type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal">

                                                </button>

                                            </div>



                                            <!-- BODY -->

                                            <div class="modal-body">

                                                <input
                                                type="hidden"
                                                name="ticket_id"
                                                value="<?php echo $ticket['ticket_id']; ?>">


                                                <div class="row g-4">


                                                    <div class="col-md-6">

                                                        <label class="form-label text-muted">

                                                            Student / Faculty

                                                        </label>

                                                        <div class="fw-semibold">

                                                            <?php echo htmlspecialchars($student); ?>

                                                        </div>

                                                    </div>



                                                    <div class="col-md-6">

                                                        <label class="form-label text-muted">

                                                            Activity Type

                                                        </label>

                                                        <div class="fw-semibold">

                                                            <?php echo htmlspecialchars($type); ?>

                                                        </div>

                                                    </div>



                                                    <div class="col-md-6">

                                                        <label class="form-label text-muted">

                                                            Event Name

                                                        </label>

                                                        <div class="fw-semibold">

                                                            <?php echo htmlspecialchars($event); ?>

                                                        </div>

                                                    </div>



                                                    <div class="col-md-6">

                                                        <label class="form-label text-muted">

                                                            Organization

                                                        </label>

                                                        <div class="fw-semibold">

                                                            <?php echo htmlspecialchars($college); ?>

                                                        </div>

                                                    </div>



                                                    <div class="col-md-6">

                                                        <label class="form-label text-muted">

                                                            Department

                                                        </label>

                                                        <div class="fw-semibold">

                                                            <?php echo htmlspecialchars($department); ?>

                                                        </div>

                                                    </div>



                                                    <div class="col-md-6">

                                                        <label class="form-label text-muted">

                                                            Duration

                                                        </label>

                                                        <div class="fw-semibold">

                                                            <?php echo $start; ?>

                                                            —

                                                            <?php echo $end; ?>

                                                        </div>

                                                    </div>

                                                    <!-- PROOF FILE -->

<div class="col-md-12">

    <label class="form-label text-muted">

        Supporting Proof

    </label>

    <div>

        <?php if (!empty($ticket['proof_file'])): ?>

            <a href="<?php echo BASE_URL; ?>/<?php echo urlencode($ticket['proof_file']); ?>"
            target="_blank"
            class="btn btn-outline-primary">

                <i class="fa-solid fa-file-arrow-up me-1"></i>

                View Uploaded Proof

            </a>

        <?php else: ?>

            <div class="text-muted">

                No supporting file uploaded.

            </div>

        <?php endif; ?>

    </div>

</div>

                                                </div>



                                                <!-- REMARKS -->

                                                <div class="mt-4">

                                                    <label class="form-label">

                                                        Remarks

                                                    </label>

                                                    <textarea

                                                        name="remarks"

                                                        class="form-control"

                                                        rows="4"

                                                        placeholder="Enter approval / rejection remarks..."

                                                        required></textarea>

                                                </div>

                                            </div>



                                            <!-- FOOTER -->

                                            <div class="modal-footer">


                                                <button

                                                    type="submit"

                                                    name="action"

                                                    value="approve"

                                                    class="btn btn-success">

                                                    <i class="fa-solid fa-check me-1"></i>

                                                    Approve

                                                </button>



                                                <button

                                                    type="submit"

                                                    name="action"

                                                    value="return"

                                                    class="btn btn-warning text-dark">

                                                    <i class="fa-solid fa-rotate-left me-1"></i>

                                                    Return

                                                </button>



                                                <button

                                                    type="submit"

                                                    name="action"

                                                    value="reject"

                                                    class="btn btn-danger">

                                                    <i class="fa-solid fa-xmark me-1"></i>

                                                    Reject

                                                </button>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="9"
                                class="text-center py-5 text-muted">

                                    <i class="fa-solid fa-folder-open fa-2x mb-3"></i>

                                    <br>

                                    No Dean requests pending currently.

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<?php require_once "../../includes/footer.php"; ?>