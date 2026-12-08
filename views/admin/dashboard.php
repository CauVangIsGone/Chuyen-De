<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Admin Interface</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">WELCOME</li>
        </ol>
        <div id="chart" style="height: 250px;"></div>
    </div>
</main>

<script>
    $(document).ready(function () {
        var chart = new Morris.Area({
            element: 'chart',
            xkey: 'date',
            ykeys: ['revenue'],
            labels: ['Revenue'],
            xLabels: 'day',
            postUnits: 'đ'
        });
        $.getJSON(<?= json_encode(url('/admin/chart-data?range=1y')) ?>, function (data) {
            chart.setData(data);
        });
    });
</script>
