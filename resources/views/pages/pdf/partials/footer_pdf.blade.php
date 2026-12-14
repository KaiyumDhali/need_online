<style>
    .pdf-footer {
        position: fixed;
        bottom: -20px;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 8px;
        color: #444;
    }
    .pdf-footer table {
        width: 100%;
        border-collapse: collapse;
    }
    .pdf-footer td {
        border: none;
        padding: 2px 5px;
        width: 50%;
    }
    .pdf-footer td:first-child {
        text-align: left;
    }
    .pdf-footer td:last-child {
        text-align: right;
    }
</style>

<div class="pdf-footer">
    <table>
        <tr>
            <td>Design and Developed By: NRB Software</td>
            <td>{{ date('l, F j, Y h:i A') }}</td>
        </tr>
    </table>
</div>

<script type="text/php">
    if (isset($pdf)) {
        $font = $fontMetrics->get_font("helvetica", "normal");
        $size = 8;
        $pdf->page_text(500, 807, "Page {PAGE_NUM} of {PAGE_COUNT}", $font, $size, array(0,0,0));
    }
</script>