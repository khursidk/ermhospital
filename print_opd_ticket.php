<?php
require_once './config/database.php';

if (!isset($_GET['ticket_id']) || empty($_GET['ticket_id'])) {
    die("Ticket ID required");
}

$ticket_id = clean_input($_GET['ticket_id']);

// Get OPD ticket details
$query = "SELECT t.*, p.name as patient_name, p.uhid, p.dob, p.gender, p.address, 
          p.mobile_number, p.aadhar_number, p.father_name, 
          d.full_name as doctor_name, d.specialization, d.doctor_id as doc_id
          FROM opd_tickets t 
          JOIN patients p ON t.patient_id = p.id 
          JOIN doctors d ON t.doctor_id = d.id 
          WHERE t.id = '$ticket_id'";

$result = mysqli_query($conn, $query);
$ticket = mysqli_fetch_assoc($result);

if (!$ticket) {
    die("OPD ticket not found");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPD Ticket - <?php echo $ticket['ticket_no']; ?></title>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 0.5cm;
            }
            body {
                margin: 0;
                padding: 10px;
                font-size: 12px;
            }
            .no-print {
                display: none !important;
            }
            .print-btn {
                display: none !important;
            }
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        .ticket-container {
            width: 21cm;
            min-height: 29.7cm;
            margin: 0 auto;
            background: white;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 3px double #007bff;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .hospital-name {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 5px;
        }
        .hospital-address {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        .ticket-number {
            font-size: 32px;
            font-weight: bold;
            color: #dc3545;
            margin: 15px 0;
            text-align: center;
        }
        .section-title {
            background: #007bff;
            color: white;
            padding: 8px 15px;
            font-weight: bold;
            margin: 20px 0 10px 0;
            border-radius: 4px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        .info-label {
            width: 180px;
            font-weight: bold;
            color: #333;
        }
        .info-value {
            flex: 1;
            color: #555;
        }
        .payment-box {
            background: #f8f9fa;
            border: 2px solid #28a745;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .amount-box {
            background: #d4edda;
            border: 2px solid #28a745;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin: 20px 0;
        }
        .amount-value {
            font-size: 28px;
            font-weight: bold;
            color: #155724;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed #ccc;
            color: #666;
            font-size: 12px;
        }
        .signature-box {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .signature {
            text-align: center;
            width: 200px;
            border-top: 1px solid #000;
            padding-top: 10px;
            margin-top: 50px;
        }
        .print-btn {
            text-align: center;
            margin: 20px auto;
            padding: 20px;
        }
        .btn {
            padding: 12px 30px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 0 10px;
        }
        .btn:hover {
            background: #0056b3;
        }
        .qr-code {
            text-align: center;
            margin: 20px 0;
        }
        .qr-code img {
            width: 120px;
            height: 120px;
        }
        /* For cutting line */
        .cut-line {
            border-top: 2px dashed #999;
            margin: 20px 0;
            text-align: center;
            color: #999;
            font-size: 12px;
        }
        .receipt-duplicate {
            border-top: 3px solid #000;
            padding-top: 20px;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <div class="print-btn no-print">
        <button onclick="window.print()" class="btn">🖨️ Print Ticket</button>
        <button onclick="window.close()" class="btn">✖️ Close</button>
        <button onclick="downloadAsPDF()" class="btn">📄 Save as PDF</button>
    </div>
    
    <div class="ticket-container">
        <!-- Original Receipt -->
        <div class="header">
            <div class="hospital-name">HIGHTECH MEDICAL HOSPITAL</div>
            <div class="hospital-address">123 Medical Street, Healthcare City, PIN: 560001</div>
            <div>Phone: 1800-123-456 | Email: info@hmh.com | Website: www.hmh.com</div>
        </div>
        
        <div class="ticket-number">OPD TICKET: <?php echo $ticket['ticket_no']; ?></div>
        
        <!-- Patient Information -->
        <div class="section-title">PATIENT INFORMATION</div>
        <div class="info-grid">
            <div>
                <div class="info-row">
                    <div class="info-label">Patient Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['patient_name']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Father's Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['father_name'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Date of Birth:</div>
                    <div class="info-value"><?php echo date('d-m-Y', strtotime($ticket['dob'])); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Gender:</div>
                    <div class="info-value"><?php echo $ticket['gender']; ?></div>
                </div>
            </div>
            <div>
                <div class="info-row">
                    <div class="info-label">UHID:</div>
                    <div class="info-value"><?php echo $ticket['uhid']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Mobile Number:</div>
                    <div class="info-value"><?php echo $ticket['mobile_number']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Aadhar Number:</div>
                    <div class="info-value"><?php echo $ticket['aadhar_number']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Address:</div>
                    <div class="info-value"><?php echo nl2br(htmlspecialchars($ticket['address'] ?? 'Not provided')); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Doctor & Visit Information -->
        <div class="section-title">DOCTOR & VISIT INFORMATION</div>
        <div class="info-grid">
            <div>
                <div class="info-row">
                    <div class="info-label">Consulting Doctor:</div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['doctor_name']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Doctor ID:</div>
                    <div class="info-value"><?php echo $ticket['doc_id']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Specialization:</div>
                    <div class="info-value"><?php echo $ticket['specialization']; ?></div>
                </div>
            </div>
            <div>
                <div class="info-row">
                    <div class="info-label">Visit Date:</div>
                    <div class="info-value"><?php echo date('d-m-Y', strtotime($ticket['visit_date'])); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Visit Time:</div>
                    <div class="info-value"><?php echo date('h:i A', strtotime($ticket['visit_time'])); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Ticket Generated:</div>
                    <div class="info-value"><?php echo date('d-m-Y h:i A', strtotime($ticket['created_at'])); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Payment Information -->
        <div class="section-title">PAYMENT INFORMATION</div>
        <div class="payment-box">
            <div class="info-grid">
                <div>
                    <div class="info-row">
                        <div class="info-label">Consultation Fee:</div>
                        <div class="info-value">₹<?php echo number_format($ticket['consultation_fee'], 2); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Amount Paid:</div>
                        <div class="info-value">₹<?php echo number_format($ticket['payment_amount'], 2); ?></div>
                    </div>
                </div>
                <div>
                    <div class="info-row">
                        <div class="info-label">Payment Mode:</div>
                        <div class="info-value"><?php echo $ticket['payment_mode']; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Payment Status:</div>
                        <div class="info-value">
                            <span style="background: <?php echo $ticket['payment_status'] == 'Paid' ? '#d4edda' : '#f8d7da'; ?>; 
                                  color: <?php echo $ticket['payment_status'] == 'Paid' ? '#155724' : '#721c24'; ?>; 
                                  padding: 4px 10px; border-radius: 12px; font-weight: bold;">
                                <?php echo $ticket['payment_status']; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Amount in Words -->
        <div class="amount-box">
            <div>Amount in Words:</div>
            <div class="amount-value">₹<?php echo number_format($ticket['payment_amount'], 2); ?></div>
            <div style="font-size: 14px; color: #666; margin-top: 5px;">
                <?php echo amountToWords($ticket['payment_amount']); ?>
            </div>
        </div>
        
        <!-- Symptoms if any -->
        <?php if (!empty($ticket['symptoms'])): ?>
        <div class="section-title">SYMPTOMS / CHIEF COMPLAINTS</div>
        <div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo nl2br(htmlspecialchars($ticket['symptoms'])); ?>
        </div>
        <?php endif; ?>
        
        <!-- QR Code Placeholder (You can add actual QR code generation here) -->
        <div class="qr-code">
            <!-- Add QR code here if you have a generator -->
            <div style="width: 120px; height: 120px; background: #f0f0f0; border: 1px dashed #ccc; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                <div style="text-align: center; color: #999;">
                    <div style="font-size: 10px;">QR Code</div>
                    <div style="font-size: 8px;"><?php echo $ticket['ticket_no']; ?></div>
                </div>
            </div>
        </div>
        
        <!-- Signatures -->
        <div class="signature-box">
            <div class="signature">
                <div>_________________________</div>
                <div>Patient's Signature</div>
            </div>
            <div class="signature">
                <div>_________________________</div>
                <div>Cashier's Signature</div>
            </div>
            <div class="signature">
                <div>_________________________</div>
                <div>Doctor's Signature</div>
            </div>
        </div>
        
        <div class="footer">
            <div>This is a computer generated receipt. No signature required.</div>
            <div>Printed on: <?php echo date('d-m-Y h:i A'); ?></div>
            <div style="margin-top: 10px; color: #dc3545; font-weight: bold;">
                🏥 Thank you for choosing HighTech Medical Hospital 🏥
            </div>
        </div>
        
        <!-- Cut Line for Duplicate -->
        <div class="cut-line">━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ CUT HERE ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━</div>
        
        <!-- Duplicate Copy -->
        <div class="receipt-duplicate">
            <div style="text-align: center; color: #666; margin-bottom: 20px;">
                <strong>DUPLICATE COPY</strong>
            </div>
            <div class="header">
                <div class="hospital-name">HIGHTECH MEDICAL HOSPITAL</div>
                <div class="ticket-number" style="font-size: 24px;">OPD TICKET: <?php echo $ticket['ticket_no']; ?></div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin: 20px 0;">
                <div>
                    <div><strong>Patient:</strong> <?php echo htmlspecialchars($ticket['patient_name']); ?></div>
                    <div><strong>UHID:</strong> <?php echo $ticket['uhid']; ?></div>
                    <div><strong>Mobile:</strong> <?php echo $ticket['mobile_number']; ?></div>
                </div>
                <div>
                    <div><strong>Doctor:</strong> <?php echo htmlspecialchars($ticket['doctor_name']); ?></div>
                    <div><strong>Date:</strong> <?php echo date('d-m-Y', strtotime($ticket['visit_date'])); ?></div>
                    <div><strong>Time:</strong> <?php echo date('h:i A', strtotime($ticket['visit_time'])); ?></div>
                </div>
            </div>
            
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; text-align: center; margin: 20px 0;">
                <div><strong>Payment Amount:</strong> ₹<?php echo number_format($ticket['payment_amount'], 2); ?></div>
                <div><strong>Payment Mode:</strong> <?php echo $ticket['payment_mode']; ?></div>
                <div><strong>Status:</strong> <?php echo $ticket['payment_status']; ?></div>
            </div>
            
            <div style="text-align: center; margin-top: 30px; color: #666; font-size: 11px;">
                <div>This duplicate copy is for hospital records only.</div>
                <div>Ticket ID: <?php echo $ticket['ticket_no']; ?> | Printed: <?php echo date('d-m-Y h:i A'); ?></div>
            </div>
        </div>
    </div>
    
    <script>
        // Print automatically when page loads
        window.onload = function() {
            // Auto-print if requested
            if (window.location.search.includes('autoprint')) {
                window.print();
            }
        };
        
        // Download as PDF using browser's print to PDF
        function downloadAsPDF() {
            window.print();
        }
        
        // Add amount to words function (basic version)
        function amountToWords(n) {
            // You can add a proper number to words conversion here
            // For now, returning the number
            return 'Rupees ' + n.toFixed(2) + ' Only';
        }
    </script>
</body>
</html>

<?php
// Helper function for amount in words (simplified version)
function amountToWords($number) {
    $words = array(
        '0' => 'Zero', '1' => 'One', '2' => 'Two', '3' => 'Three', '4' => 'Four',
        '5' => 'Five', '6' => 'Six', '7' => 'Seven', '8' => 'Eight', '9' => 'Nine',
        '10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve', '13' => 'Thirteen',
        '14' => 'Fourteen', '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
        '18' => 'Eighteen', '19' => 'Nineteen', '20' => 'Twenty', '30' => 'Thirty',
        '40' => 'Forty', '50' => 'Fifty', '60' => 'Sixty', '70' => 'Seventy',
        '80' => 'Eighty', '90' => 'Ninety'
    );
    
    $rupees = floor($number);
    $paise = round(($number - $rupees) * 100);
    
    $result = numberToWords($rupees) . ' Rupees';
    if ($paise > 0) {
        $result .= ' and ' . numberToWords($paise) . ' Paise';
    }
    
    return $result . ' Only';
}

function numberToWords($num) {
    // Simplified number to words function
    // For full implementation, you might want to use a library
    if ($num <= 20) {
        return getWord($num);
    } elseif ($num < 100) {
        return getWord(floor($num / 10) * 10) . ' ' . getWord($num % 10);
    } elseif ($num < 1000) {
        return getWord(floor($num / 100)) . ' Hundred ' . numberToWords($num % 100);
    } elseif ($num < 100000) {
        return numberToWords(floor($num / 1000)) . ' Thousand ' . numberToWords($num % 1000);
    } elseif ($num < 10000000) {
        return numberToWords(floor($num / 100000)) . ' Lakh ' . numberToWords($num % 100000);
    }
    
    return 'Number too large';
}

function getWord($num) {
    $words = [
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
        11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty',
        50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    ];
    
    return isset($words[$num]) ? $words[$num] : '';
}
?>