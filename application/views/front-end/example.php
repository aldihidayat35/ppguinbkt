<?php $this->load->view('front-end/bagan/header'); ?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h1><?php echo $title; ?></h1>
            <p><?php echo $content; ?></p>
            
            <!-- Contoh tabel yang akan menggunakan DataTable -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Table Example</h3>
                </div>
                <div class="card-body">
                    <table id="example-table" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Office</th>
                                <th>Age</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="custom-class">Tiger Nixon</td>
                                <td>System Architect</td>
                                <td>Edinburgh</td>
                                <td>61</td>
                            </tr>
                            <tr>
                                <td class="custom-class">Garrett Winters</td>
                                <td>Accountant</td>
                                <td>Tokyo</td>
                                <td>63</td>
                            </tr>
                            <tr>
                                <td class="custom-class">Ashton Cox</td>
                                <td>Junior Technical Author</td>
                                <td>San Francisco</td>
                                <td>66</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Contoh chart -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Chart Example</h3>
                </div>
                <div class="card-body">
                    <canvas id="myChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('front-end/bagan/footer'); ?>
