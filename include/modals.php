 <!-- Submit Modal -->
 <div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalLabel">ยืนยันการบันทึก</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 ยืนยันการบันทึกข้อมูล ?
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                 <button id="btnSubmit" type="button" class="btn btn-primary">ยืนยัน</button>
             </div>
         </div>
     </div>
 </div>


 <!-- Emps Modal -->
 <div class="modal fade" id="empModal" tabindex="-1" aria-labelledby="exampleempModal" aria-hidden="true">
     <div class="modal-dialog modal-dialog-scrollable">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalLabel">เลือกพนักงาน</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <div class="d-flex flex-column">
                     <label for="">ไปทำงานที่: <span class="primary" id='machineShera'></span></label>
                     <label for="">งาน: <span class="text-warning" id='workType'></span></label>
                     <label for="">จำนวน: <span class="text-warning" id='request_qty'></span></label>
                     <label for="">จำนวนที่เลือก: <span class="text-warning" id='qty_pick'></span></label>
                     <label for="">เลขที่เอกสาร: <span class="text-success" id='doc'></span></label>
                     <div id='divEmps'>

                     </div>
                 </div>
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                 <button id="confirmEmp" type="button" class="btn btn-primary">ยืนยัน</button>
             </div>
         </div>
     </div>
 </div>


 <!-- Change Emps Modal -->
 <div class="modal fade" id="changeempModal" tabindex="-1" aria-labelledby="exampleempModal" aria-hidden="true">
     <div class="modal-dialog modal-dialog-scrollable">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalLabel">เลือกพนักงาน</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <div class="d-flex flex-column">
                     <div id='ChangedivEmps'>

                     </div>
                 </div>
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                 <button id="confirmChangeEmp" type="button" class="btn btn-primary">ยืนยัน</button>
             </div>
         </div>
     </div>
 </div>


 <!-- Change Emps Modal -->
 <div class="modal fade" id="alertBox" tabindex="-1" aria-labelledby="exampleempModal" aria-hidden="true">
     <div class="modal-dialog modal-dialog-scrollable">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalLabel">ผลลัพธ์จากการสแกน QR Code</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <div class="d-flex flex-column">
                     <label for=""><span class="text-danger" id="textAlert">Test</span></label>
                 </div>
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-primary" data-bs-dismiss="modal">ตกลง</button>
             </div>
         </div>
     </div>
 </div>