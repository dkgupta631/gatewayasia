<div class="modal fade" id="empModal" role="dialog">
  
    <div class="modal-dialog">
     <!-- Modal content-->
     <div class="modal-content" id="divtoprint">
      
      <!--<div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Details</h4>
      </div>-->
      <div class="modal-body-book" id="pdfdocprint">
 
      </div>
      <div class="modal-footer">
       <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
     </div>
    </div>
   </div>
   <div class="modal fade" id="mapModal" role="dialog">
  
    <div class="modal-dialog">
     <!-- Modal content-->
     <div class="modal-content" id="divtoprint">
      
      <!--<div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Details</h4>
      </div>-->

      <div class="modal-body-map" >
 
      </div>
      <div class="modal-footer">
       <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
     </div>
    </div>
   </div>



<div id="modalforstatuschange" class="modal fade" role="dialog">
  <div class="modal-dialog">
      <span id="planidformodalpopup"></span>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Please Confirm</h4>
      </div>
      <div class="modal-body modalstatuschangecontent">
        Are you sure you want to change the lead status?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" id="submitupdatecheckliststatus">Confirm</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
      </div>
    </div>

  </div>
</div>




<script type="text/javascript">
  
   // $('body').on('change','#txtBType',function(e){
   //          $('.sale').hide();
   //           $('.rent').hide();
            
   //          $('.' + $(this).val()).show();
   //      });

       

    $('body').on('click','.userinfo',function(e){
   var id = this.id;
  /// alert(id);
   var splitid = id.split('_');
   var userid = splitid[1];
   var complexstatus = splitid[2];
   var types = $(this).attr('data-types');
   

   // AJAX request
   $.ajax({
     url: '<?php require_once __DIR__ . '/php_compat.php'; echo WEB_URL."booking/book.php"; ?>',
    type: 'post',
    data: {userid: userid,status:complexstatus,types:types},
    success: function(response){ 

      // Add response in Modal body
      $('.modal-body-book').html(response);
      $('.modal-body-book').find('#datetimepicker').datetimepicker();

      // Display Modal
      $('#empModal').modal('show'); 
    }
  });
 });

/////map popup/////////////////////////
    $('body').on('click','.mapshow',function(e){
   var id = this.id;
 //alert(id);
  // var splitid = id.split('_');
   //var userid = splitid[1];
    //  var complexstatus = splitid[2];

        var embed ="<iframe width='100%' height='500' frameborder='0' scrolling='no'  marginheight='0' marginwidth='0'   src='//maps.google.com/maps?&amp;q="+ encodeURIComponent(id) +"&amp;output=embed&amp;zoom=17'></iframe>";
       // $('.addressmap').html(embed);
        

      // Add response in Modal body
      $('.modal-body-map').html(embed);
      //$('.modal-body-book').find('#datetimepicker').datetimepicker();

      // Display Modal
       $('#mapModal').modal('show'); 

  
 });
</script>
</div>
<!-- /.content-wrapper -->

<footer class="main-footer">
    
    <div class="row bottom-logo m-0">
      
      <img src="<?php echo WEB_URL; ?>img/gw-logo.png">
      
  </div>

  
  </footer>
<!-- /.control-sidebar -->
<div class='control-sidebar-bg'></div>
</div>
<!-- ./wrapper -->
<!-- Bootstrap 3.3.2 JS -->

<script src="<?php echo WEB_URL; ?>bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<!-- SlimScroll -->
<script src="<?php echo WEB_URL; ?>plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<!-- FastClick -->
<script src='<?php echo WEB_URL; ?>plugins/fastclick/fastclick.min.js'></script>
<!-- AdminLTE App -->
<script src="<?php echo WEB_URL; ?>dist/js/app.min.js" type="text/javascript"></script>
<!-- Demo -->
<script src="<?php echo WEB_URL; ?>dist/js/demo.js" type="text/javascript"></script>
<!-- iCheck 1.0.1 -->
<script src="<?php echo WEB_URL; ?>plugins/iCheck/icheck.min.js" type="text/javascript"></script>
<!-- DATA TABES SCRIPT -->
<script src="<?php echo WEB_URL; ?>plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="<?php echo WEB_URL; ?>plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
<!-- iCheck 1.0.1 -->
<script src="<?php echo WEB_URL; ?>dist/js/jquery.mask.min.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/common.js" type="text/javascript"></script>
<script src="<?php echo WEB_URL; ?>dist/js/dataTables.responsive.min.js" type="text/javascript"></script>
<script src="<?php echo WEB_URL; ?>dist/js/dataTables.tableTools.min.js" type="text/javascript"></script>
<script src="<?php echo WEB_URL; ?>plugins/datepicker/bootstrap-datepicker.js" type="text/javascript"></script>

<script src='<?php echo WEB_URL; ?>plugins/select2/select2.js'></script>
<link href="<?php echo WEB_URL; ?>dist/css/select2.css" rel="stylesheet" type="text/css" />

  <script src="<?php echo WEB_URL; ?>dist/js/jquery.datetimepicker.js"></script>
<link href="<?php echo WEB_URL; ?>dist/css/pikaday.css" rel="stylesheet" type="text/css" />
<script src="<?php echo WEB_URL; ?>dist/js/pikaday.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/moment.js"></script>
<input type="hidden" id="web_url" value="<?php echo WEB_URL; ?>" />


<!-- Date time picker -->
<!--<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script type="text/javascript" src="<?php //echo WEB_URL; ?>assets/js/jquery.simple-dtpicker.js"></script>
<link type="text/css" href="<?php //echo WEB_URL; ?>assets/css/jquery.simple-dtpicker.css" rel="stylesheet" />
<script type="text/javascript">
    $(function(){
      $('.datetime').appendDtpicker({
        "dateFormat": "YYYY-MM-DD hh:mm:00"
      });
    });
  </script>-->

<script>
  $(document).ready(function() {
    $('#employeefilter').select2();
    $( "#contractidsnewforbill" ).select2();
    $( ".unitsearchselect" ).select2();


  });
  var currentdate = '<?= gw_date('Y-m-d') ?>';
    
   
   var picker = new Pikaday(
    {
        numberOfMonths: 1,
        field: document.getElementById('availdate'),
        firstDay: 1,
        minDate: new Date(currentdate),
        format: 'D/M/YYYY',
        toString(date, format) {
            // you should do formatting based on the passed format,
            // but we will just return 'D/M/YYYY' for simplicity
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        },
        onSelect: function(date) {
            searchresults();
    }
        //yearRange: [2000,2020]
    });

   var pickeremp = new Pikaday(
    {
        numberOfMonths: 2,
        field: document.getElementById('dtaeemployeefilter'),
        
        
        format: 'D/M/YYYY',
        toString(date, format) {
            // you should do formatting based on the passed format,
            // but we will just return 'D/M/YYYY' for simplicity
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        },
        onSelect: function(date) {
            searchemployeeresult();
    }
        //yearRange: [2000,2020]
    });



</script>

<script type="text/javascript">
  
       function searchresults(){
            var formdatanew = $('#searchfilterform').serialize();
             $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxsearchresult.php"; ?>',
          
          data: formdatanew+"&minprice="+$( "#slider-range" ).slider( "values", 0 )+"&maxprice="+"&maxprice="+$( "#slider-range" ).slider( "values", 1 ),
          success: function(data){
            $('.home_dash_box').html(data);
           
          },
         
            });
        }

        function searchemployeeresult(){
            var formdatanew = $('#empfilterformhome').serialize();
             $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxemployeeresult.php"; ?>',
          
          data: formdatanew,
          success: function(data){
            $('#employeeresult').html(data);
           
          },
         
            });
        }


      $(document).ready(function(){
          
          
    
        searchresults();
        searchemployeeresult();
        $('body').on('change', '#buildingselect', function(){
          var buildid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
          
          data: {buildid : buildid},
          success: function(data){
            $('#floorselect').html(data);
           
          },
         
        });
        });


        $(".formforcheckliststatuschange").submit(function(event) {

              event.preventDefault();
              var historyplanid=$(this).attr('data-historyplanid');
              $('#planidformodalpopup').html(historyplanid);
              $('#modalforstatuschange').modal('show');
             
             
          });




    $("#submitupdatecheckliststatus").click(function(event) {
           $('#modalforstatuschange').modal('hide');
           var plnid=$('#planidformodalpopup').html();
          var dataform = $('#formforcheckliststatuschange'+plnid).serialize();
         $('#formforcheckliststatuschange'+plnid).find('[name=submit]').attr('disabled','');
           
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxcheckliststatusupdate.php"; ?>',
          
          data: dataform,
          success: function(data){
           
           setTimeout(function() {location.reload();}, 2000);
          },
         
        });
        });

          
          $("form#leadformsubmit").submit(function(event) {
            event.preventDefault();
            $('[name=submitschedule]').attr('disabled','');
           //  var dataform = new FormData();
           // dataform.append('file', $('input[type=file]')[0].files[0]);
            var form = $(this);
            var formdata = false;
            if (window.FormData){
                formdata = new FormData(form[0]);
            }
           $.ajax({
          type: 'POST',
          cache: false,
          contentType: false,
          processData: false,
          url: '<?php echo WEB_URL."ajaxbooksubmit.php"; ?>',
          
          data: formdata,
          success: function(data){
            if(data){
              message = '<div class="alert alert-success">Successfully added your Lead.</div>';
            }else{
              message = '<div class="alert alert-danger">Lead cannot be added.</div>';
            }
           $('#errobookingmessage').html(message);
           
           setTimeout(function() {window.location.href = '<?php echo WEB_URL."booking/booking_list.php"; ?>';}, 2000);
          },
         
        });




        });


          $("form#leadformupdatesubmit").submit(function(event) {
          

            event.preventDefault();
            $('[name=submitupdatelead]').attr('disabled','');
           var form = $(this);
            var formdata = false;
            if (window.FormData){
                formdata = new FormData(form[0]);
            }
           $.ajax({
          type: 'POST',
          cache: false,
          contentType: false,
          processData: false,
          url: '<?php echo WEB_URL."ajaxleadupdatenews.php"; ?>',
          
          data: formdata,
          success: function(data){
            if(data){
              message = '<div class="alert alert-success">Successfully Updated your Lead.</div>';
            }else{
              message = '<div class="alert alert-danger">Lead cannot be Updated.</div>';
            }
           $('#errobookingleadupmessage').html(message);
           
           setTimeout(function() {window.location.href = '<?php echo WEB_URL."booking/booking_list.php"; ?>';}, 2000);
          },
         
        });




        });



        $('body').on('submit', '#leadhistoryformsubmit', function(event){


            event.preventDefault();
            $('[name=submitaddhistory]').attr('disabled','');
           var dataform = $('#leadhistoryformsubmit').serialize();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxleadhistoryubmit.php"; ?>',
          
          data: dataform,
          success: function(data){
            if(data){
              message = '<div class="alert alert-success">Successfully added your Lead History</div>';
            }else{
              message = '<div class="alert alert-danger">Lead history cannot be added.</div>';
            }
           $('#errohistoryleadmessage').html(message);
           
           setTimeout(function() {location.reload();}, 2000);
          },
         
        });




        });
        




        
        $('body').on('submit', '#checklisthistoryformsubmit', function(event){


            event.preventDefault();
            $('[name=submitaddhistory]').attr('disabled','');
           var dataform = $('#checklisthistoryformsubmit').serialize();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxchecklisthistorysubmit.php"; ?>',
          
          data: dataform,
          success: function(data){
            var messageTarget = $('#errohistoryleadmessage');
            var response = $.trim(data || '').toLowerCase();
            var wasSaved = response === '1' || response === 'true' || response.indexOf('1') === 0 || response.indexOf('true') === 0;
            if(wasSaved){
              message = '<div class="alert alert-success">' + (messageTarget.data('success-message') || 'Successfully added your Lead History') + '</div>';
            }else{
              message = '<div class="alert alert-danger">' + (messageTarget.data('failure-message') || 'Lead history cannot be added.') + '</div>';
            }
           messageTarget.html(message);
           if (messageTarget.length) {
             $('html, body').stop(true).animate({
               scrollTop: Math.max(0, messageTarget.offset().top - 120)
             }, 300);
           }

          setTimeout(function() {location.reload();}, 2000);
          },
         
        });
      });




         $('body').on('submit', '.checklisthistorystagesubmit', function(event){
          

            event.preventDefault();
            $(this).find('[name=submithistorystagecheck]').attr('disabled','');
            var objectform=$(this);
           var dataform = $(this).serialize();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxcheckliststagesubmit.php"; ?>',
          
          data: dataform,
          success: function(data){
            if(data){
              message = '<div class="alert alert-success">Successfully added your Lead History</div>';
            }else{
              message = '<div class="alert alert-danger">Lead history cannot be added.</div>';
            }
           objectform.find('.errohistoryleadmessage').html(message);
           
           setTimeout(function() {location.reload();}, 2000);
          },
         
        });




        });
        
        
        
         $('body').on('submit', '#callplanhistoryformsubmit', function(event){


            event.preventDefault();
            $('[name=submitaddhistory]').attr('disabled','');
           var dataform = $('#callplanhistoryformsubmit').serialize();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."callplan/ajaxcallplanhistoryubmit.php"; ?>',
          
          data: dataform,
          success: function(data){
            if(data){
              message = '<div class="alert alert-success">Successfully added your Callplan History</div>';
            }else{
              message = '<div class="alert alert-danger">Call plan cannot be added.</div>';
            }
           $('#errohistoryleadmessage').html(message);
           
           setTimeout(function() {location.reload();}, 2000);
          },
         
        });




        });


         $('body').on('click', '.onclickgotourl', function(event){

            var win = window.open($(this).attr('data-url'), '_blank');
            if (win) {
                //Browser has allowed it to be opened
                win.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }


         });


          $('body').on('submit', '.submitcallplancommon', function(event){


            event.preventDefault();
            //$(this).find('[name=submitaddhistory]').attr('disabled','');
           var dataform = $(this).serialize();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."callplan/ajaxcallplanhistoryubmit.php"; ?>',
          
          data: dataform,
          success: function(data){
            if(data){
              message = '<div class="alert alert-success">Successfully added your Callplan History</div>';
            }else{
              message = '<div class="alert alert-danger">Call plan cannot be added.</div>';
            }
           $('#errohistoryleadmessage').html(message);
           
          setTimeout(function() {location.reload();}, 2000);
          },
         
        });




        });
        

        
        


     
      });

       $( document ).ready(function() {
        
  setTimeout(function() {
      //$("#me").hide(300);
      $("#you").hide(300);
  }, 3000);

 
});
    </script>
    
<script type="text/javascript">

  // var pickercheck = new Pikaday(
  //   {
  //       numberOfMonths: 2,
  //       field: document.getElementById('datefilterforchecklist'),
  //       format: 'DD/MM/YYYY',
  //       toString(date, format) {
  //           // you should do formatting based on the passed format,
  //           // but we will just return 'D/M/YYYY' for simplicity
  //           const day = date.getDate();
  //           const month = date.getMonth() + 1;
  //           const year = date.getFullYear();
  //           formattedDate = [
  //           day < 10 ? '0' + day : day
  //           ,month < 10 ? '0' + month : month,
  //           year
           
  //         ].join('-');
  //           return formattedDate;
  //       },
        
  //   }
  //       //yearRange: [2000,2020]
  //   );


  var pickerinvoce = new Pikaday(
    {
        numberOfMonths: 2,
        field: document.getElementById('invoicedate'),
        format: 'DD/MM/YYYY',
        toString(date, format) {
            // you should do formatting based on the passed format,
            // but we will just return 'D/M/YYYY' for simplicity
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            formattedDate = [
            day < 10 ? '0' + day : day
            ,month < 10 ? '0' + month : month,
            year
           
          ].join('/');
            return formattedDate;
        },
        
    }
        //yearRange: [2000,2020]
    );



  var pickerinvoce = new Pikaday(
    {
        numberOfMonths: 2,
         field: document.getElementById('dobnew'),
         yearRange: [1919, 2050],
    //     format: 'DD/MM/YYYY',
    //     toString(date, format) {
    //         // you should do formatting based on the passed format,
    //         // but we will just return 'D/M/YYYY' for simplicity
    //         //const day = date.getDate();
    //         //const month = date.getMonth() + 1;
    //         const year = date.getFullYear();
    //         //formattedDate = [
    //        // day < 10 ? '0' + day : day
    //         //,month < 10 ? '0' + month : month,
    //        // year
           
    //      // ].join('/');
    //         //return formattedDate;
    //    // },
        
     }
        //yearRange: [1919,2050]
    );

  var pickerinvoce = new Pikaday(
    {
        numberOfMonths: 2,
         field: document.getElementById('historydate5'),
         yearRange: [1919, 2050],
    
        
     }
        
    );
  var pickerinvoce = new Pikaday(
    {
        numberOfMonths: 2,
         field: document.getElementById('historydatecallpln'),
         yearRange: [1919, 2050],
    
        
     }
        
    );

  
  
  var picker = new Pikaday(
    {
        numberOfMonths: 2,
        field: document.getElementById('datefilternew'),
        format: 'DD/MM/YYYY',
        toString(date, format) {
            // you should do formatting based on the passed format,
            // but we will just return 'D/M/YYYY' for simplicity
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            formattedDate = [
            day < 10 ? '0' + day : day
            ,month < 10 ? '0' + month : month,
            year
           
          ].join('/');
            return formattedDate;
        },
        
    }
        //yearRange: [2000,2020]
    );
  $(document).ready(function() {
    
    $('.sakotable').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true
    } );


 

    var tablelead=$('.laedlisttable').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#column3_search1').on( 'change', function () {
    tablelead
        .columns( 5 )
        .search( this.value )
        .draw();
} );
   $('#statusfilyerlead').on( 'change', function () {
    tablelead
        .columns( 8 )
        .search( this.value )
        .draw();
} );

   $('#datefilternew').on( 'change', function () {
    tablelead
        .columns( 4 )
        .search( this.value )
        .draw();
} );



   var tablesubstage=$('.classfortablesubstage').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

 $('#txttypinge').on( 'change', function () {
    tablesubstage
        .columns( 0 )
        .search( this.value )
        .draw();
} );





} );




</script>

<!-- /*Traslate Script Start*/ -->
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=gtpay143"></script>

<script type="text/javascript">
    function gtpay143() {
        // Default layout: it is hidden, and its <select> lets the flag switcher
        // (dist/js/gw-lang-switcher.js) start translating without waiting for page load.
        new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'en,km,zh-CN,ar,th,vi', autoDisplay: false}, 'gj_gtrans');
    }
    
    // default lang chinese
    /*var url = document.location.href;
    var arr=url.split('#')[1];
    if(arr != "googtrans(zh-CN)") {
        var url = document.location.href+"#googtrans(zh-CN)";
        document.location = url;
    }*/
</script>
<!-- /*Traslate Script End*/ -->

<!-- <script type="text/javascript">
  $(document).ready(function() {
    $('.sakotable').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv',
          {
            extend: 'pdf',
            exportOptions: {
              columns: [ 0, 1, 2 ]
            }
          }, 
          'excel', 'print','colvis'
        ],
        aaSorting: [[0, 'desc']],
        select: true
    } );
} );
</script> -->

</body></html>

<?php  ob_end_flush(); ?>
