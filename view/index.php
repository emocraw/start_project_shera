<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require "../include/head.php";
    ?>
    <link rel="stylesheet" href="index.css">
</head>


<body>
    <?php include('spinner.php'); ?>
    <?php include('../include/modals.php'); ?>
    <div class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Modal body text goes here.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    <div class="header">
        <?php include('../include/navbar.php'); ?>
    </div>

    <div class="container">
        <h1>ATC-LOT</h1>
        <div class="row">
            <div class="col-12 d-flex align-items-center" style="gap: 10px;">
                <label for="qrcode">QR-Code:</label>
                <input class="form-control" type="text" id="qrcode" style="width: 25%;">
                <label for="atcphase">ATC Phase:</label>
                <select class="form-select" id="atcphase" style="width: 150px;">
                    <option value="">โปรดเลือก</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                </select>
                <label for="atcnum">ATC Num:</label>
                <input class="form-control" type="text" id="atcnum2" value="" readonly placeholder="waiting.." style="border: none; background: none; width: 10%;">
                <select class="form-select" id="atcnum" style="width: 150px;">
                    <option value="">---</option>
                </select>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col d-flex align-items-center" style="gap: 10px;">
                <label for="qrcode2">QR-Code:</label><input class="form-control" type="text" id="qrcode2" value=""
                    readonly placeholder="waiting.." style="border: none; background: none; width: 25%;">
                <label for="ATCLot">ATC-Lot:</label>
                <select class="form-select" id="ATCLot" style="width: 150px;">

                </select>
                <button id="printReport" class="btn btn-info" style="width: 100px;">ปริ้น</button>
            </div>
        </div>


        <div class="row" id='lpnDetail'>

        </div>
        <div class="row mt-3">
            <div class="col-7">
                <h5>QR-Code ทั้งหมด:</h5>
                <div style="overflow-x: auto;">
                    <div id="sampletable2" style="border: 1px solid black;">
                        <table id="printtable1" class="table border border-1" style="height: 400px;">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>QR</th>
                                    <th>Batch</th>
                                    <th>Matcode</th>
                                    <th>Descrip</th>
                                    <th>Carno</th>
                                    <th>palletnum</th>
                                    <th>head</th>
                                    <th>Qty</th>
                                    <th>ATC_LOT</th>
                                    <th>STRTIME</th>
                                </tr>
                            </thead>
                            <tbody id="QrCodebody">
                                <!-- Js -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-5">
                <h5>จำนวนรวมต่อ Batch:</h5>
                <div style="overflow-x: auto;">
                    <div id="sampletable" style="border: 1px solid black;">
                        <table id="printtable2" class="table border border-1">
                            <thead>
                                <tr>
                                    <th>Batch</th>
                                    <th>Matcode</th>
                                    <th>Amount_Total</th>
                                    <th>TOTAL_Palett</th>
                                    <th>Pofile_mat</th>
                                </tr>
                            </thead>
                            <tbody id="TotalBatchbody">
                                <!-- Js -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <footer>

    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.22/jspdf.plugin.autotable.min.js"></script>
    <script src="../controller/index.js?v=1.0.8"></script>
    <script src="../controller/public.js?v=1.0.1"></script>
</body>

</html>