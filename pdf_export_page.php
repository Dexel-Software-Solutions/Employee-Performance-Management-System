<?php
/**
 * Client-side PDF generation using jsPDF + html2canvas
 * No server-side binary required. Works on any hosting.
 */
require_once 'session_check.php';
require_once 'connection.php';

// Determine who is calling - employee or supervisor
$role = (int)($_GET['role'] ?? 3);
$user = checkUserSession($role);
$user_id = $user['id'];

Database::setupConnection();
$conn = Database::$connection;

// Collect data
$type = $_GET['type'] ?? 'progress';

// Employee progress data
$kpiResult = $conn->query("SELECT id, category_key, category_name FROM kpi_categories ORDER BY id");
$kpiData = [];
while ($row = $kpiResult->fetch_assoc()) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM tasks WHERE assigned_to_user_id=? AND kpi_category_id=?");
    $stmt->bind_param("ii", $user_id, $row['id']);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) as done FROM tasks WHERE assigned_to_user_id=? AND kpi_category_id=? AND status IN ('approved','completed')");
    $stmt->bind_param("ii", $user_id, $row['id']);
    $stmt->execute();
    $done = $stmt->get_result()->fetch_assoc()['done'];
    $stmt->close();

    $pct = $total > 0 ? round(($done/$total)*100) : 0;
    $kpiData[] = ['key'=>$row['category_key'],'name'=>$row['category_name'],'total'=>$total,'done'=>$done,'pct'=>$pct];
}

$overallDone  = array_sum(array_column($kpiData,'done'));
$overallTotal = array_sum(array_column($kpiData,'total'));
$overallPct   = $overallTotal > 0 ? round(($overallDone/$overallTotal)*100) : 0;

$name = htmlspecialchars($user['first_name'].' '.$user['last_name']);
$generatedAt = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Progress Report — <?php echo $name; ?></title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: Arial, sans-serif; background: #f0f2f5; }
  .toolbar {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    background: #1a3c6e; color: #fff;
    padding: 10px 24px; display: flex; align-items: center; gap: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,.3);
  }
  .toolbar h3 { flex: 1; font-size: 16px; }
  .toolbar button {
    background: #fff; color: #1a3c6e;
    border: none; border-radius: 6px;
    padding: 8px 20px; font-size: 14px; font-weight: 700;
    cursor: pointer; transition: background .2s;
  }
  .toolbar button:hover { background: #e8f0fe; }
  .toolbar .btn-close-pg {
    background: rgba(255,255,255,.15); color: #fff;
    border: 1px solid rgba(255,255,255,.3);
  }
  .toolbar .btn-close-pg:hover { background: rgba(255,255,255,.25); }

  #report {
    max-width: 800px; margin: 72px auto 40px;
    background: #fff; border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,.1);
    overflow: hidden;
  }
  .report-header {
    background: linear-gradient(135deg, #1a3c6e 0%, #2d6abf 100%);
    color: #fff; padding: 32px 36px 24px;
  }
  .report-header h1 { font-size: 22px; margin-bottom: 4px; }
  .report-header p  { font-size: 13px; opacity: .8; }
  .report-body { padding: 28px 36px; }

  .info-grid {
    display: grid; grid-template-columns: repeat(2,1fr); gap: 12px 24px;
    margin-bottom: 24px;
  }
  .info-item label { font-size: 11px; color: #888; text-transform: uppercase; display: block; }
  .info-item span  { font-size: 15px; font-weight: 600; color: #1a1a2e; }

  .section-title {
    font-size: 14px; font-weight: 700; color: #1a3c6e;
    border-bottom: 2px solid #1a3c6e; padding-bottom: 6px;
    margin: 20px 0 14px;
  }

  .progress-bar-wrap { margin-bottom: 14px; }
  .pb-label { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 4px; }
  .pb-track { height: 12px; background: #e8edf5; border-radius: 6px; overflow: hidden; }
  .pb-fill  { height: 100%; border-radius: 6px;
    background: linear-gradient(90deg,#1a3c6e,#2d6abf);
    transition: width .6s ease; }
  .pb-fill.good { background: linear-gradient(90deg,#22c55e,#16a34a); }
  .pb-fill.warn { background: linear-gradient(90deg,#f59e0b,#d97706); }

  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  th { background: #1a3c6e; color: #fff; padding: 8px 12px; text-align: left; }
  td { border-bottom: 1px solid #e8edf5; padding: 8px 12px; }
  tr:last-child td { border-bottom: none; }
  tr:nth-child(even) td { background: #f8faff; }

  .overall-box {
    background: linear-gradient(135deg,#1a3c6e,#2d6abf);
    border-radius: 10px; padding: 20px 24px;
    color: #fff; display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 20px;
  }
  .overall-box .num { font-size: 36px; font-weight: 700; }
  .overall-box .lbl { font-size: 13px; opacity: .8; }
  .overall-box .badge {
    background: rgba(255,255,255,.2); border-radius: 8px;
    padding: 8px 16px; font-size: 14px; font-weight: 600;
  }

  @media print {
    .toolbar { display: none; }
    body { background: #fff; }
    #report { margin: 0; box-shadow: none; border-radius: 0; }
  }
  #loadingOverlay {
    display:none; position:fixed; inset:0; background:rgba(255,255,255,.85);
    z-index:999; align-items:center; justify-content:center; flex-direction:column;
  }
  #loadingOverlay.show { display:flex; }
  .spinner {
    width:48px;height:48px;border:4px solid #e8edf5;
    border-top-color:#1a3c6e;border-radius:50%;
    animation:spin .8s linear infinite; margin-bottom:12px;
  }
  @keyframes spin{to{transform:rotate(360deg)}}
</style>
</head>
<body>

<div class="toolbar">
  <h3>📄 Progress Report Preview</h3>
  <button onclick="downloadPDF()">⬇ Download PDF</button>
  <button onclick="window.print()">🖨 Print</button>
  <button class="btn-close-pg" onclick="window.close()">✕ Close</button>
</div>

<div id="loadingOverlay">
  <div class="spinner"></div>
  <p style="color:#1a3c6e;font-weight:600">Generating PDF…</p>
</div>

<div id="report">
  <div class="report-header">
    <h1>Field Officer Progress Report</h1>
    <p>Generated: <?php echo $generatedAt; ?> &nbsp;|&nbsp; System: Field Officer's Progress System</p>
  </div>
  <div class="report-body">

    <div class="overall-box">
      <div>
        <div class="lbl">Overall Progress</div>
        <div class="num"><?php echo $overallPct; ?>%</div>
      </div>
      <div class="badge">
        <?php
          if($overallPct >= 80) echo '🌟 Excellent';
          elseif($overallPct >= 60) echo '👍 Good';
          elseif($overallPct >= 40) echo '📈 Average';
          else echo '⚠ Needs Improvement';
        ?>
      </div>
    </div>

    <div class="section-title">Officer Information</div>
    <div class="info-grid">
      <div class="info-item"><label>Full Name</label><span><?php echo $name; ?></span></div>
      <div class="info-item"><label>Username</label><span><?php echo htmlspecialchars($user['username']); ?></span></div>
      <div class="info-item"><label>Email</label><span><?php echo htmlspecialchars($user['email']); ?></span></div>
      <div class="info-item"><label>Department</label><span><?php echo htmlspecialchars($user['department'] ?? 'N/A'); ?></span></div>
      <div class="info-item"><label>Ministry</label><span><?php echo htmlspecialchars($user['ministry'] ?? 'N/A'); ?></span></div>
      <div class="info-item"><label>Period</label><span><?php echo date('F Y'); ?></span></div>
      <div class="info-item"><label>Total Tasks</label><span><?php echo $overallTotal; ?></span></div>
      <div class="info-item"><label>Completed Tasks</label><span><?php echo $overallDone; ?></span></div>
    </div>

    <div class="section-title">KPI Category Progress</div>
    <?php foreach ($kpiData as $kpi): 
      $cls = $kpi['pct'] >= 70 ? 'good' : ($kpi['pct'] >= 40 ? '' : 'warn');
    ?>
    <div class="progress-bar-wrap">
      <div class="pb-label">
        <span><strong><?php echo htmlspecialchars($kpi['key']); ?>.</strong> <?php echo htmlspecialchars($kpi['name']); ?></span>
        <span><?php echo $kpi['done']; ?>/<?php echo $kpi['total']; ?> tasks &nbsp; <strong><?php echo $kpi['pct']; ?>%</strong></span>
      </div>
      <div class="pb-track"><div class="pb-fill <?php echo $cls; ?>" style="width:<?php echo $kpi['pct']; ?>%"></div></div>
    </div>
    <?php endforeach; ?>

    <div class="section-title">Detailed Breakdown</div>
    <table>
      <thead><tr><th>KPI Category</th><th>Total Tasks</th><th>Completed</th><th>Pending</th><th>Progress</th></tr></thead>
      <tbody>
        <?php foreach ($kpiData as $kpi): ?>
        <tr>
          <td><strong><?php echo htmlspecialchars($kpi['key']); ?></strong> — <?php echo htmlspecialchars($kpi['name']); ?></td>
          <td><?php echo $kpi['total']; ?></td>
          <td><?php echo $kpi['done']; ?></td>
          <td><?php echo $kpi['total'] - $kpi['done']; ?></td>
          <td><?php echo $kpi['pct']; ?>%</td>
        </tr>
        <?php endforeach; ?>
        <tr style="font-weight:700;background:#f0f4ff">
          <td>Overall</td>
          <td><?php echo $overallTotal; ?></td>
          <td><?php echo $overallDone; ?></td>
          <td><?php echo $overallTotal-$overallDone; ?></td>
          <td><?php echo $overallPct; ?>%</td>
        </tr>
      </tbody>
    </table>

  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
async function downloadPDF() {
    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.add('show');

    try {
        const { jsPDF } = window.jspdf;
        const report = document.getElementById('report');

        const canvas = await html2canvas(report, {
            scale: 2,
            useCORS: true,
            logging: false,
            backgroundColor: '#ffffff'
        });

        const imgData = canvas.toDataURL('image/jpeg', 0.92);
        const pdf     = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

        const pageW  = pdf.internal.pageSize.getWidth();
        const pageH  = pdf.internal.pageSize.getHeight();
        const margin = 8;
        const imgW   = pageW - margin * 2;
        const imgH   = (canvas.height * imgW) / canvas.width;

        let yPos = margin;
        let remainH = imgH;

        while (remainH > 0) {
            const sliceH = Math.min(remainH, pageH - margin * 2);
            const srcY   = (imgH - remainH) * (canvas.height / imgH);
            const srcH   = sliceH * (canvas.height / imgH);

            // Slice canvas
            const tmp = document.createElement('canvas');
            tmp.width  = canvas.width;
            tmp.height = srcH;
            const ctx = tmp.getContext('2d');
            ctx.drawImage(canvas, 0, srcY, canvas.width, srcH, 0, 0, canvas.width, srcH);

            pdf.addImage(tmp.toDataURL('image/jpeg', 0.92), 'JPEG', margin, yPos, imgW, sliceH);
            remainH -= sliceH;
            if (remainH > 0) { pdf.addPage(); yPos = margin; }
        }

        const filename = 'progress_report_<?php echo date("Y-m-d"); ?>.pdf';
        pdf.save(filename);
    } catch (err) {
        console.error('PDF generation failed:', err);
        alert('PDF generation failed. Using print fallback.');
        window.print();
    }

    overlay.classList.remove('show');
}
</script>
</body>
</html>
