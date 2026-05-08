<?php

require_once "../includes/role_check.php";
require_once "../includes/api_helper.php";
require_once "../config.php";

/* ======================================
VALIDATE TICKET
====================================== */

if (!isset($_GET['ticket_id'])) {

echo "Invalid Request";
exit;

}

$ticket_id = $_GET['ticket_id'];

/* ======================================
CREATE / FETCH LETTER NUMBER
====================================== */

try {

$letterResponse = callAPI(

FETCH_API,
"POST",

[
"action" => "create_letter_record",

"ticket_id" =>
$ticket_id,

"issued_by" =>
$_SESSION['user_id']

]

);

if (

isset($letterResponse['status']) &&
$letterResponse['status'] === "success"

) {

$letter_no =
$letterResponse['letter_number'];

}

else {

$letter_no =
"LIET/SDMS/" . date("Y") . "/TEMP";

}

}

catch (Exception $e) {

$letter_no =
"LIET/SDMS/" . date("Y") . "/TEMP";

}


/* ======================================
FETCH TICKET
====================================== */

try {

$response = callAPI(

FETCH_API,
"GET",

[
"action" => "fetch_ticket_details",
"ticket_id" => $ticket_id
]

);

if (
isset($response['status']) &&
$response['status'] === "success"
) {

$ticket = $response['ticket'];

}

else {

echo "Ticket not found.";
exit;

}

}

catch (Exception $e) {

echo "Error fetching ticket.";
exit;

}



/* ======================================
LOAD TCPDF
====================================== */

require_once "../libs/tcpdf/tcpdf.php";


$pdf = new TCPDF();

$pdf->SetCreator('SDMS');
$pdf->SetAuthor('College_name Institute of Engineering & Technology');
$pdf->SetTitle('Letter of Approval');

$pdf->SetMargins(20, 40, 20);
$pdf->AddPage();

$pdf->SetFont('times', '', 12);


/* ======================================
FETCH DATA
====================================== */

$name =
$ticket['student_name'] ?? '';

$roll_number =
$ticket['roll_number'] ?? '';

$dept_code =
$ticket['dept_code'] ?? '';

$section =
$ticket['section'] ?? '';

$department_section = '';

if (!empty($dept_code)) {

$department_section = $dept_code;

if (!empty($section)) {

$department_section .= " - " . $section;

}

}

$role =
$ticket['role'] ?? 'Student';

$event =
$ticket['event_name'] ?? '';

$event_type =
$ticket['event_type'] ?? '';

$college =
$ticket['college_name'] ?? '';

$start =
date("d M Y",
strtotime($ticket['start_date']));

$end =
date("d M Y",
strtotime($ticket['end_date']));

$date_today =
date("d M Y");


/* ======================================
LETTER NUMBER
====================================== */

$year = date("Y");

$letter_no =
"COLLEGE/SDMS/{$year}/" .
str_pad($ticket_id, 4, "0", STR_PAD_LEFT);



/* ======================================
HEADER IMAGE
====================================== */

$logo =
__DIR__ . "/../assets/images/letter_header.png";

$dean_sign =
__DIR__ . "/../assets/images/dean.png";


$pdf->Image(
$logo,
15,
10,
180
);






/* ======================================
LETTER TITLE
====================================== */

$pdf->Ln(10);

$pdf->SetFont('times', 'B', 14);

$pdf->Cell(
0,
10,
"LETTER OF APPROVAL",
0,
1,
'C'
);

$pdf->SetFont('times', '', 12);



/* ======================================
LETTER CONTENT
====================================== */

$html = "";


/* ======================================
STUDENT LETTER
====================================== */

if ($role === "Student") {

$html = "

<table width='100%'>

<tr>

<td width='70%'>

<b>Ref No:</b> {$letter_no}

</td>

<td align='right'>

&nbsp;&nbsp;&nbsp;<b>Date:</b> {$date_today}

</td>

</tr>

</table>


<br>


<p>

To,<br>

<b>{$name}</b><br>
Roll No: {$roll_number}<br>
{$department_section}<br>

College_name Institute of Engineering & Technology

</p>


<br>


<p>

<b>Subject:</b>
Permission to Participate in {$event_type}

</p>


<br>


<p align='justify'>

This is to certify that <b>{$name}</b>, a student of College_name Institute of Engineering & Technology, is hereby granted permission to participate in the <b>{$event_type}</b> titled <b>{$event}</b>, organized by <b>{$college}</b>, scheduled to be conducted from <b>{$start}</b> to <b>{$end}</b>.

</p>


<p align='justify'>

The student is permitted to represent the institution in the above-mentioned academic/technical activity. Participation in such events enhances practical exposure, fosters innovation, and strengthens professional competence among students.

</p>


<p align='justify'>

The student is expected to maintain discipline, uphold institutional values, and ensure that the reputation of the institute is preserved throughout the participation period.

</p>


<br><br>

";

}



/* ======================================
FACULTY LETTER
====================================== */

else {

$html = "

<table width='100%'>

<tr>

<td width='70%'>

<b>Ref No:</b> {$letter_no}

</td>

<td align='right'>

<b>Date:</b> {$date_today}

</td>

</tr>

</table>


<br>


<p>

To,<br>

<b>{$name}</b>

</p>


<br>


<p>

<b>Subject:</b>
Permission to Attend {$event_type}

</p>


<br>


<p align='justify'>

This is to certify that <b>{$name}</b>, a faculty member of College_name Institute of Engineering & Technology, is hereby granted permission to attend the <b>{$event_type}</b> titled <b>{$event}</b>, organized by <b>{$college}</b>, scheduled from <b>{$start}</b> to <b>{$end}</b>.

</p>


<p align='justify'>

Participation in such professional development programs contributes to academic excellence, curriculum enhancement, and institutional growth. The faculty member is encouraged to actively engage and acquire knowledge beneficial to students and academic activities.

</p>


<p align='justify'>

Upon completion, the faculty member is expected to share the knowledge gained with colleagues and integrate relevant insights into teaching practices.

</p>


<br><br>

";

}



/* Write main content */

$pdf->writeHTML(
$html,
true,
false,
true,
false,
''
);

/* ======================================
QR CODE
====================================== */

$verify_url =
BASE_URL . "/verify_letter.php?ticket_id="
. $ticket_id;

$pdf->write2DBarcode(
$verify_url,
'QRCODE,H',
20,
$pdf->GetY() + 10,
30,
30
);

/* ======================================
SIGNATURE BLOCK (Professional Layout)
====================================== */

$y = $pdf->GetY() + 15;

/* Signature Image */

if (file_exists($dean_sign)) {

$pdf->Image(
$dean_sign,
145,   // X Position
$y,
35     // Width
);

}

/* Signature Text */

$pdf->SetXY(140, $y + 28);

$pdf->SetFont('times', 'B', 12);

$pdf->Cell(
60,
6,
"Dr Vasanth K Y, Dean IIC",
0,
1,
'C'
);

$pdf->SetX(140);

$pdf->SetFont('times', '', 11);

$pdf->Cell(
60,
6,
"Lendi Institute of Engineering & Technology",
0,
1,
'C'
);



/* ======================================
OUTPUT
====================================== */

$pdf->Output(
"Approval_Letter_{$ticket_id}.pdf",
"I"
);

?>