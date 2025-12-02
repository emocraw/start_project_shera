
let qrcodes = [];
$(document).ready(app);
// let isProcessing = false;
async function app() {

    $('#atcphase').on('click', async function () {
        const atcphase = $('#atcphase').val();
        const $selectElement = $('#atcnum');

        $selectElement.empty();
        $('#ATCLot').empty();
        $('#qrcode').val('');
        $('#qrcode2').val('');
        $('#ATCLotinput').val('');
        $('#atcnum2').val('');
        $('#QrCodebody').empty();
        $('#TotalBatchbody').empty();

        $selectElement.append($('<option>', { value: '', text: '---' }));

        if (atcphase === '1') {
            for (let i = 1; i <= 12; i++) {
                const formattedValue = i;
                $selectElement.append($('<option>', {
                    value: formattedValue,
                    text: formattedValue
                }));
            }
        } else if (atcphase === '2') {
            for (let i = 13; i <= 24; i++) {
                $selectElement.append($('<option>', {
                    value: i,
                    text: i
                }));
            }
        } else if (atcphase === '3') {
            for (let i = 25; i <= 34; i++) {
                $selectElement.append($('<option>', {
                    value: i,
                    text: i
                }));
            }
        } else if (atcphase === '4') {
            for (let i = 35; i <= 43; i++) {
                $selectElement.append($('<option>', {
                    value: i,
                    text: i
                }));
            }
        } else {
            $('#ATCLot').val('').empty();
        }
    });

    $('#atcnum').on('change', async function () {
        $('#QrCodebody').empty();
        $('#TotalBatchbody').empty();
        const atcNum = $('#atcnum').val();
        $('.overlay').show();
        const url = '../model/action.php';
        const headers = new Headers();
        headers.append('Content-Type', 'application/json');
        headers.append('Authorization', 'Bearer ' + token);
        const requestData = {
            // Request body data
            function: 'getatcnum',
            atcNum
        };
        const requestOptions = {
            method: 'POST',
            headers: headers,
            body: JSON.stringify(requestData)
        };
        console.log(JSON.stringify(requestData));
        try {
            const response = await fetch(url, requestOptions);
            const status = response.status;
            const data = await response.json();
            if (status != 200) {
                alertText(data.message)
                $('.overlay').hide();
                return;
            }
            const $selectElement = $('#ATCLot');
            $selectElement.empty(); // ลบ option เดิมทั้งหมด
            $selectElement.append($('<option>', { value: '', text: 'โปรดเลือก' }));
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(item => {
                    if (item.processorder !== null && item.processorder !== '') {
                        $selectElement.append($('<option>', {
                            value: item.ATC_LOT,
                            text: item.ATC_LOT
                        }));
                    }
                });
            } else {
                $selectElement.empty();
                alert('ไม่พบข้อมูล');
                return;
            }
        } catch (error) {
            // Handle any errors
            console.log('Error:', error);
        } finally {
            $('.overlay').hide();
            $('#qrcode').val('');
            $('#qrcode2').val('');
            $('#atcnum2').val('');
            $('#ATCLotinput').val('');
        }
    });

    $('#ATCLot').on('change', async function () {
        $('.overlay').show();
        $('#QrCodebody').empty();
        $('#TotalBatchbody').empty();
        const get = await getAllQR();
        const getbatch = await getTotalBatch();
        QrCodebody(get);
        TotalBatchbody(getbatch);
        $('.overlay').hide();
    });
    // เมื่อกด Enter ใน input qrcode
    $('#qrcode').on('keypress', async function (event) {
        if (event.which === 13) {
            $('.overlay').show();
            const result = await getATCNumV2();
            console.log(result);
            const QR = result[0].QR;
            const ATCNUM = result[0].ATCNUM;
            const ATCLOT = result[0].ATC_LOT;
            const length = ATCNUM.length;
            const lastTwoChars = ATCNUM.substring(length - 2);
            const remainingChars = ATCNUM.substring(0, length - 2);
            const qrcode = await getAllQRV2(ATCNUM);
            QrCodebody(qrcode);
            const batch = await getTotalBatchV2(ATCLOT);
            TotalBatchbody(batch);
            $('#qrcode2').val(QR);
            $('#atcphase').val(remainingChars);
            $('#atcnum2').val(lastTwoChars);
            $('#atcnum').val('');
            const $selectElement = $('#ATCLot');
            $selectElement.empty(); // ลบ option เดิมทั้งหมด
            $selectElement.append($('<option>', { value: ATCLOT, text: ATCLOT }));
            $('#spinner').hide();
        }
    });
    $('#profileDiv').empty();
    $('.overlay').hide();
}

async function getAllQR() {
    $('.overlay').show();
    // const atcNum = $('#atcnum').val();
    const ATCLot = $('#ATCLot').val();
    const url = '../model/action.php';
    const headers = new Headers();
    headers.append('Content-Type', 'application/json');
    headers.append('Authorization', 'Bearer ' + token);
    const requestData = {
        // Request body data
        function: 'getQrCodes',
        ATCLot
    };
    const requestOptions = {
        method: 'POST',
        headers: headers,
        body: JSON.stringify(requestData)
    };
    console.log(JSON.stringify(requestData));
    try {
        const response = await fetch(url, requestOptions);
        const status = response.status;
        const data = await response.json();
        if (status != 200) {
            alertText(data.message)
            $('.overlay').hide();
            return;
        }
        return data;
    } catch (error) {
        // Handle any errors
        console.log('Error:', error);
    } finally {
        $('.overlay').hide();
    }
}
async function getTotalBatch() {
    $('.overlay').show();
    const ATCLot = $('#ATCLot').val();
    const url = '../model/action.php';
    const headers = new Headers();
    headers.append('Content-Type', 'application/json');
    headers.append('Authorization', 'Bearer ' + token);
    const requestData = {
        // Request body data
        function: 'gettotalbatch',
        ATCLot
    };
    const requestOptions = {
        method: 'POST',
        headers: headers,
        body: JSON.stringify(requestData)
    };
    console.log(JSON.stringify(requestData));
    try {
        const response = await fetch(url, requestOptions);
        const status = response.status;
        const data = await response.json();
        if (status != 200) {
            alert(data.message);
            $('.overlay').hide();
            return;
        }
        return data;
    } catch (error) {
        // Handle any errors
        console.log('Error:', error);
    } finally {
        $('.overlay').hide();
    }
}
async function getAllQRV2(atclot) {
    $('.overlay').show();
    const qrcode = $('#qrcode').val();
    const url = '../model/action.php';
    const headers = new Headers();
    headers.append('Content-Type', 'application/json');
    headers.append('Authorization', 'Bearer ' + token);
    const requestData = {
        // Request body data
        function: 'getAllQR_v2',
        atclot
    };
    const requestOptions = {
        method: 'POST',
        headers: headers,
        body: JSON.stringify(requestData)
    };
    // const url = `../api/atclot/getatcnum_v2.php?qrcode=${qrcode}`;
    console.log(JSON.stringify(requestData));
    try {
        const response = await fetch(url, requestOptions);
        const status = response.status;
        const data = await response.json();
        if (status != 200) {
            alertText(data.message)
            $('.overlay').hide();
            return;
        }
        return data;
    } catch (error) {
        // Handle any errors
        console.log('Error:', error);
    } finally {
        $('.overlay').hide();
    }
}
async function getATCNumV2() {
    $('.overlay').show();
    const qrcode = $('#qrcode').val();
    const url = '../model/action.php';
    const headers = new Headers();
    headers.append('Content-Type', 'application/json');
    headers.append('Authorization', 'Bearer ' + token);
    const requestData = {
        // Request body data
        function: 'getatcnum_v2',
        qrcode
    };
    const requestOptions = {
        method: 'POST',
        headers: headers,
        body: JSON.stringify(requestData)
    };
    console.log(JSON.stringify(requestData));
    try {
        const response = await fetch(url, requestOptions);
        const status = response.status;
        const data = await response.json();
        console.log(data);
        if (status != 200) {
            alertText(data.message)
            $('.overlay').hide();
            return;
        }
        return data;
    } catch (error) {
        // Handle any errors
        console.log('Error:', error);
    } finally {
        $('.overlay').hide();
    }
}

async function getTotalBatchV2(atclot) {
    $('.overlay').show();
    console.log('gettotalbatch_v2');
    const url = '../model/action.php';
    const headers = new Headers();
    headers.append('Content-Type', 'application/json');
    headers.append('Authorization', 'Bearer ' + token);
    const requestData = {
        // Request body data
        function: 'gettotalbatch_v2',
        atclot
    };
    const requestOptions = {
        method: 'POST',
        headers: headers,
        body: JSON.stringify(requestData)
    };
    // const url = `../api/atclot/getatcnum_v2.php?qrcode=${qrcode}`;
    console.log(JSON.stringify(requestData));
    try {
        const response = await fetch(url, requestOptions);
        const status = response.status;
        const data = await response.json();
        if (status != 200) {
            alertText(data.message)
            $('.overlay').hide();
            return;
        }
        return data;
    } catch (error) {
        // Handle any errors
        console.log('Error:', error);
    } finally {
        $('.overlay').hide();
    }
}
async function QrCodebody(data) {
    const $tableBody = $('#QrCodebody');
    $tableBody.empty();
    let count = 1;
    console.log(data);
    if (data.length === 0) {
        $tableBody.append(`
            <tr>
                <td colspan="12" class="text-center"><h3>NO Data!</h3></td>
            </tr>
        `);
        return;
    }

    data.forEach(item => {
        let stringDate = "";
        if (item.STRTIME) {
            stringDate = item.STRTIME.date.substring(0, 16);
        }
        if (item.lotcolumn2 == "" || item.lotcolumn2 == null) {
            $tableBody.append(`
            <tr>
                <td>${count++}</td>
                <td>${item.QR}</td>
                <td>${item.Batch}</td>
                <td>${item.Matcode}</td>
                <td>${item.matdescription}</td>
                <td>${item.Carno}</td>
                <td>${item.palletnum}</td>
                <td>${item.headstr}</td>
                <td>${item.Qty}</td>
                <td>${item.ATC_LOT}</td>
                <td>${stringDate}</td>
            </tr>
        `);
        } else {
            $tableBody.append(`
            <tr>
                <td>${count++}</td>
                <td>${item.QR}</td>
                <td>${item.Batch}</td>
                <td>${item.lotcolumn2}</td>
                <td>${item.matdescription2}</td>
                <td>${item.Carno}</td>
                <td>${item.palletnum}</td>
                <td>${item.headstr}</td>
                <td>${item.Qty}</td>
                <td>${item.ATC_LOT}</td>
                <td>${stringDate}</td>
            </tr>
        `);
        }
    });
}

async function TotalBatchbody(data) {
    const $tableBody = $('#TotalBatchbody');
    $tableBody.empty();
    if (data.length === 0) {
        $tableBody.append(`
            <tr>
                <td colspan="5" class="text-center"><h3>NO Data!</h3></td>
            </tr>
        `);
        return;
    }
    console.log(data);
    data.forEach(item => {
        if (item.lotcolumn2 == '' || item.lotcolumn2 == null) {
            $tableBody.append(`
            <tr>
                <td>${item.Batch}</td>
                <td>${item.Matcode}</td>
                <td>${item.Amount_Total}</td>
                <td>${item.TOTAL_Palett}</td>
                <td>${item.Pofile_mat}</td>
            </tr>
        `);
        } else {
            $tableBody.append(`
            <tr>
                <td>${item.Batch}</td>
                <td>${item.lotcolumn2}</td>
                <td>${item.Amount_Total}</td>
                <td>${item.TOTAL_Palett}</td>
                <td>${item.Pofile_mat}</td>
            </tr>
        `);
        }

    });
}


// ปุ่มพิมพ์รายงาน
$('#printReport').on('click', async function () {
    const input2 = $('#ATCLot').val().trim();
    if (input2 !== "") {
        if (confirm("ปริ้นรายงาน ATC-LOT")) {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'landscape', // 👈 แนวนอน
                unit: 'mm',
                format: 'a4'
            });
            let pageNumber = 1;

            doc.setFontSize(10);
            doc.text("ATC Report", doc.internal.pageSize.getWidth() / 2, 10, { align: 'center' });
            doc.text("Date: " + new Date().toLocaleString(), 10, 20);

            doc.autoTable({
                html: '#printtable2',
                styles: {
                    overflow: 'linebreak',
                    fontSize: 8,
                    cellPadding: 1,
                    lineWidth: 0.1,
                    lineColor: [0, 0, 0]
                },
                tableWidth: 'auto',
                margin: { top: 25, left: 10, right: 10, bottom: 10 }
            });

            doc.autoTable({
                html: '#printtable1',
                styles: {
                    overflow: 'linebreak',
                    fontSize: 8,
                    cellPadding: 1,
                    lineWidth: 0.1,
                    lineColor: [0, 0, 0]
                },
                tableWidth: 'auto',
                margin: { left: 10, right: 10, bottom: 10 },
                didDrawPage: function (data) {
                    const pageHeight = doc.internal.pageSize.height;
                    const pageWidth = doc.internal.pageSize.width;

                    doc.setFontSize(8);
                    doc.text("Shera", pageWidth / 2, pageHeight - 10, { align: 'center' });
                    doc.text("Page " + pageNumber, pageWidth - 20, pageHeight - 10);
                    pageNumber++;
                }
            });

            doc.save('ATC_Report.pdf');
        }
    } else {
        alert("ไม่สามารถปริ้นรายงานได้ กรุณาเลือก ATC_Lot ก่อน!!");
    }
});

