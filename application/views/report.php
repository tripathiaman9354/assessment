<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/sidebar'); ?>

<link rel="stylesheet" href="https://cdn.datatables.net/3.1.8/css/dataTables.dataTables.min.css">

<section id="main-content">
    <section class="wrapper">
        <div class="typo-agile">
            <h2 class="w3ls_head">Service Report</h2>

            <form method="get" class="form-inline">
                <label>From</label>
                <input type="date" name="from" class="form-control" value="<?php echo html_escape($from); ?>" required>

                <label>To</label>
                <input type="date" name="to" class="form-control" value="<?php echo html_escape($to); ?>" required>

                <button type="submit" class="btn btn-primary">Search</button>
            </form>
            <br>

            <table id="example" class="display">
                <thead>
                    <tr>
                        <th>UserID</th>
                        <?php foreach ($services as $service) { ?>
                            <th><?php echo $service; ?></th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report as $user_id => $totals) { ?>
                        <tr>
                            <td><?php echo $user_id; ?></td>
                            <?php foreach ($services as $service) { ?>
                                <td>
                                    <?php
                                    if (isset($totals[$service])) {
                                        echo $totals[$service];
                                    } else {
                                        echo 0;
                                    }
                                    ?>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

<?php $this->load->view('layout/footer'); ?>

<script src="https://cdn.datatables.net/3.1.8/js/dataTables.min.js"></script>
<script>
    new DataTable('#example', {
        scrollX: true
    });
</script>
</body>
</html>