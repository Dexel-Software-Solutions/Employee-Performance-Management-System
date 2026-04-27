<?php
/**
 * Supervisor PDF export page - renders HTML from session + downloads via jsPDF
 */
require_once 'session_init.php';
if (!isset($_SESSION['user_id']) || (int)$_SESSION['role_id'] !== 2) {
    die('Unauthorized');
}
$html     = $_SESSION['pdf_export_html']     ?? '<p>No report data.</p>';
$filename = $_SESSION['pdf_export_filename'] ?? 'report.pdf';
// Clear from session
unset($_SESSION['pdf_export_html'], $_SESSION['pdf_export_filename']);
$jsFilename = addslashes($filename);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Supervisor Report — PDF Export</title>
<style>
  body { font-family: Arial, sans-serif; background:#f0f2f5; }
  .toolbar {
    position:fixed;top:0;left:0;right:0;z-index:100;
    background:#1a3c6e;color:#fff;
    padding:10px 24px;display:flex;align-items:center;gap:12px;
    box-shadow:0 2px 8px rgba(0,0,0,.3);
  }
  .toolbar h3{flex:1;font-size:16px;}
  .toolbar button {
    background:#fff;color:#1a3c6e;border:none;border-radius:6px;
    padding:8px 20px;font-size:14px;font-weight:700;cursor:pointer;
  }
  .toolbar button:hover{background:#e8f0fe;}
  .close-btn{background:rgba(255,255,255,.15)!important;color:#fff!important;
    border:1px solid rgba(255,255,255,.3)!important;}
  #report-wrap{max-width:900px;margin:70px auto 40px;background:#fff;
    border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.1);overflow:hidden;padding:24px;}
  #loadingOverlay{display:none;position:fixed;inset:0;background:rgba(255,255,255,.85);
    z-index:999;align-items:center;justify-content:center;flex-direction:column;}
  #loadingOverlay.show{display:flex;}
  .spinner{width:48px;height:48px;border:4px solid #e8edf5;border-top-color:#1a3c6e;
    border-radius:50%;animation:spin .8s linear infinite;margin-bottom:12px;}
  @keyframes spin{to{transform:rotate(360deg)}}
  @media print{.toolbar{display:none;}body{background:#fff;}
    #report-wrap{margin:0;box-shadow:none;border-radius:0;}}
</style>
</head>
<body>
<div class="toolbar">
  <h3>📄 Supervisor Report Preview</h3>
  <button onclick="downloadPDF()">⬇ Download PDF</button>
  <button onclick="window.print()">🖨 Print</button>
  <button class="close-btn" onclick="history.back()">✕ Back</button>
</div>
<div id="loadingOverlay"><div class="spinner"></div><p style="color:#1a3c6e;font-weight:600">Generating PDF…</p></div>
<div id="report-wrap">
  <?php
  // Strip DOCTYPE/html/body tags from stored HTML, just show body content
  $inner = preg_replace('/<\/?(!DOCTYPE|html|head|body)[^>]*>/i', '', $html);
  echo $inner;
  ?>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
async function downloadPDF() {
    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.add('show');
    try {
        const { jsPDF } = window.jspdf;
        const report = document.getElementById('report-wrap');
        const canvas = await html2canvas(report, { scale: 2, useCORS: true, backgroundColor: '#ffffff' });
        const imgData = canvas.toDataURL('image/jpeg', 0.92);
        const pdf = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
        const pageW = pdf.internal.pageSize.getWidth();
        const pageH = pdf.internal.pageSize.getHeight();
        const margin = 8;
        const imgW = pageW - margin * 2;
        const imgH = (canvas.height * imgW) / canvas.width;
        let yPos = margin, remainH = imgH;
        while (remainH > 0) {
            const sliceH = Math.min(remainH, pageH - margin * 2);
            const srcY = (imgH - remainH) * (canvas.height / imgH);
            const srcH = sliceH * (canvas.height / imgH);
            const tmp = document.createElement('canvas');
            tmp.width = canvas.width; tmp.height = srcH;
            tmp.getContext('2d').drawImage(canvas, 0, srcY, canvas.width, srcH, 0, 0, canvas.width, srcH);
            pdf.addImage(tmp.toDataURL('image/jpeg', 0.92), 'JPEG', margin, yPos, imgW, sliceH);
            remainH -= sliceH;
            if (remainH > 0) { pdf.addPage(); yPos = margin; }
        }
        pdf.save('<?php echo $jsFilename; ?>');
    } catch(err) {
        alert('PDF generation failed. Using print fallback.'); window.print();
    }
    overlay.classList.remove('show');
}
</script>
</body>
</html>
