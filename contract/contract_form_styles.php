<?php /* Shared by edit_contract.php and generate_contract.php: section and review popup styles. */ ?>
<style>
    .box.box-info.leadbox {
    padding: 16px 5px;
}
.qr-btn{
    padding:7px 15px;
    text-decoration:none;
    background:#b23939;
    color:#fff;
    margin-top:25px;
}
.qr-btn:hover{
    color:#fff;
}
.d_Flex{
    display:flex;
    justify-content:center;
    align-items:center;
}
.parking-qr {
    width: 100%;
    height: 300px;
    display: flex;
    justify-content: center;
    align-items: center;
    padding:10px;
}
.parking-qr img{
    width:250px;
    height:250px;
}
.parking-qr-details{
    padding:10px;
}
.parking-qr-details p{
    font-size:16px;
    margin-top:10px;
    color:#000;
    font-weight:600;
    display:flex;
    justify-content:space-between;
}

.btn-hv{
    color:#364978;
}
.btn-hv:hover{
    color:#fff;
}
.insiderows{
    padding-top:10px;
}
select {
-webkit-appearance: listbox !important;

}

.contract-service-days-cs {
    font-family: inherit;
    color: #333333;
    padding: 10px 0;
    display: flex;
}

/* Style the main title label */
.contract-service-days > label:first-of-type {
    font-weight: 600;
    font-size: 14px;
    color: #0a2540;
    margin-right: 16px;
    min-width: 110px;
}

/* Style each checkbox option label */
.contract-service-days label:not(:first-of-type) {
   
    cursor: pointer;
    font-size: 14px;
    font-weight: 400;
    color: #4a5568;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 6px 12px;
    border-radius: 6px;
    margin-right: 8px;
    margin-bottom: 6px;
    transition: all 0.2s ease-in-out;
}

/* Customize the native checkboxes */
.contract-service-days input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    width: 16px;
    height: 16px;
    border: 2px solid #cbd5e1;
    border-radius: 4px;
    outline: none;
    margin-right: 6px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background-color: #ffffff;
    transition: all 0.2s ease;
}

/* Checkbox Checked State */
.contract-service-days input[type="checkbox"]:checked {
    background-color: #0a2540;
    border-color: #0a2540;
}

/* Add a checkmark icon using CSS */
.contract-service-days input[type="checkbox"]:checked::after {
    content: "";
    width: 4px;
    height: 8px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
    margin-bottom: 2px;
}

/* Highlight the wrapper label when its checkbox is checked */
.contract-service-days input[type="checkbox"]:checked + span, /* If wrapped in a span */
.contract-service-days input[type="checkbox"]:checked {
    /* Triggers state change for parent label */
}

/* Parent label highlight when checked (using CSS has() selector) */
.contract-service-days label:not(:first-of-type):has(input[type="checkbox"]:checked) {
    background-color: #f0f4f8;
    border-color: #0a2540;
    color: #0a2540;
    font-weight: 500;
}

/* Hover effects */
.contract-service-days label:not(:first-of-type):hover {
    border-color: #0a2540;
}

.lnd-slots p{
margin:15px 0;}

/* Day Block Card Styling */
.lnd-slots .laundry-slot-day {
   
   background-color: #e0e6f3 !important;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px;
    font-size: 14px !important;
    font-weight: 600 !important;
    color: #0a2540;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    float: none;
    margin: 5px 10px !important;
min-height: 100px;
}

.lnd-slots .laundry-slot-day:hover {
    border-color: #cbd5e1;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}

/* Multi-Select Box Styling */
.lnd-slots .laundry-slot-day select {
       margin-top: 8px;
    width: 190px;
    min-width: unset !important;
    height: 40px !important;
    padding: 6px;
    font-size: 13px;
    font-family: inherit;
    color: #334155;
    background-color: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 6px !important;
    outline: none;
    transition: all 0.2s ease-in-out;
}

/* Multi-Select Focus & Active States */
.lnd-slots .laundry-slot-day select:focus {
    border-color: #0a2540;
    box-shadow: 0 0 0 3px rgba(10, 37, 64, 0.15);
    background-color: #ffffff;
}

/* Styling Options inside Multi-Select */
.lnd-slots .laundry-slot-day select option {
    padding: 6px 10px;
    border-radius: 4px;
    margin-bottom: 2px;
}

.lnd-slots .laundry-slot-day select option:checked {
    background-color: #0a2540 linear-gradient(0deg, #0a2540 0%, #0a2540 100%);
    color: #ffffff;
}

/* Disabled State Styling */
.lnd-slots .laundry-slot-day select:disabled {
    background-color: #f1f5f9;
    border-color: #e2e8f0;
    color: #94a3b8;
    cursor: not-allowed;
}

.cnt-unit-his-mn {
       font-family: inherit;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    /* background-color: #f8fafc; */
    /* border: 1px solid #e2e8f0; */
    border-radius: 12px;
    padding: 0 16px;
}

/* Individual Widget Cards */
.cnt-unit-his-mn > div[class*="gj_cuh_"] {
   flex: 1 1 150px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    background-color: #e1f6ca;
    border: 1px solid #0760154d;
    border-radius: 8px;
    padding: 12px 16px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    transition: all 0.2s ease-in-out;
}

/* Widget Card Hover Effect */
.cnt-unit-his-mn > div[class*="gj_cuh_"]:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 10px rgba(10, 37, 64, 0.06);
    transform: translateY(-1px);
}

/* Widget Title / Label */
.cnt-unit-his-mn label {
   font-size: 11px !important;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #64748b;
    margin-bottom: 6px;
    display: block;
}

/* Widget Value Text */
.cnt-unit-his-mn p {
    font-size: 16px !important;
    font-weight: 600;
    color: #1e293b !important;
    margin: 0;
    line-height: 1.3;
}

/* Special Accent Widget: Complex */
.cnt-unit-his-mn .gj_cuh_compl_div {
    border-left: 3px solid #0a2540;
}

.cnt-unit-his-mn .gj_cuh_complex {
    color: #0a2540;
}

/* Date Widgets */
.cnt-unit-his-mn .gj_cuh_fromdate,
.cnt-unit-his-mn .gj_cuh_todate {
    font-size: 13px;
    color: #475569;
    letter-spacing: -0.2px;
}

/* Active Status Badge Widget */
.cnt-unit-his-mn .gj_cuh_active {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: fit-content;
    background-color: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
    font-size: 12px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
}

.ga-group-fields {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 14px 16px !important;
    align-items: start !important;
    width: 100% !important;
    box-sizing: border-box !important;
    padding: 16px !important;
}

/* Hide the group checkbox from the layout */
.ga-group-fields > .ga-selected-group {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    opacity: 0 !important;
    pointer-events: none !important;
}

/* All labels */
.ga-group-fields > label {
    display: flex !important;
    flex-direction: column !important;
    justify-content: flex-start !important;
    align-items: stretch !important;
    gap: 6px !important;
    width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    box-sizing: border-box !important;
    font-size: 13px !important;
    line-height: 1.4 !important;
}

/* First row: four fields */
.ga-group-fields > label:nth-of-type(1) {
    grid-column: 1 !important;
    grid-row: 1 !important;
}

.ga-group-fields > label:nth-of-type(2) {
    grid-column: 2 !important;
    grid-row: 1 !important;
}

.ga-group-fields > label:nth-of-type(3) {
    grid-column: 3 !important;
    grid-row: 1 !important;
}

.ga-group-fields > label:nth-of-type(4) {
    grid-column: 4 !important;
    grid-row: 1 !important;
}

/* Second row */
.ga-group-fields > label:nth-of-type(5) {
    grid-column: 1 !important;
    grid-row: 2 !important;
}

.ga-group-fields > label:nth-of-type(6) {
    grid-column: 2 !important;
    grid-row: 2 !important;
}

.ga-group-fields > label:nth-of-type(7) {
    grid-column: 3 !important;
    grid-row: 2 !important;
}

/* Inputs and select */
.ga-group-fields > label input:not([type="checkbox"]),
.ga-group-fields > label select {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    height: 38px !important;
    padding: 8px 10px !important;
    margin: 0 !important;
    box-sizing: border-box !important;
    border-radius: 4px !important;
}

/* Recurring checkbox */
.ga-group-fields > label input[type="checkbox"] {
    width: 17px !important;
    height: 17px !important;
    margin: 3px 0 !important;
}

/* Recurring help text */
.ga-group-fields .ga-recurrence-help {
    display: block !important;
    font-size: 11px !important;
    line-height: 1.4 !important;
    margin-top: 3px !important;
}

.contractnewclass select{
background-image:unset !important;}

/* ---- Contract review popup (Generate Contract): same look as the Auto Invoice card (2026-12-23) ---- */
.modal-backdrop.show{opacity:.5}
#contractviewmodal{padding-right:0!important}
#contractviewmodal .modal-dialog{width:min(1040px,94vw);max-width:none;margin:28px auto}
#contractviewmodal .modal-content{border:0;border-radius:12px;overflow:hidden;box-shadow:0 20px 50px rgba(15,23,42,.28)}
#contractviewmodal .modal-header{display:flex;flex-direction:row-reverse;align-items:center;justify-content:space-between;background:#364978;color:#fff;padding:13px 20px;border:0;min-height:0}
#contractviewmodal .modal-header:before,#contractviewmodal .modal-header:after{display:none}
#contractviewmodal .modal-title{display:flex;align-items:center;gap:10px;margin:0;font-size:16px;font-weight:600;color:#fff;line-height:30px}
#contractviewmodal .modal-title small{color:rgba(255,255,255,.72);font-size:12px;font-weight:400}
#contractviewmodal .gw-cv-ico{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;background:rgba(255,255,255,.14);font-size:14px}
#contractviewmodal .modal-header .close{float:none;margin:0;padding:0 4px;color:#fff;opacity:.85;text-shadow:none;font-size:28px;font-weight:300;line-height:1;cursor:pointer}
#contractviewmodal .modal-header .close:hover{opacity:1}
#contractviewmodal .modal-body{background:#f4f6fa;padding:18px;max-height:calc(100vh - 190px);overflow-y:auto}
#contractviewmodal section.contractnewclass{float:none!important;width:100%!important;min-height:0!important;height:auto!important;padding:0!important;margin:0 0 14px!important;background:#fff;border:1px solid #e3e8f0;border-radius:10px;overflow:hidden;box-shadow:0 1px 3px rgba(16,24,40,.05)}
#contractviewmodal section.contractnewclass:last-child{margin-bottom:0!important}
#contractviewmodal section.contractnewclass>.row{margin:0!important}
#contractviewmodal .insidecolstyle{float:none;width:100%;padding:0!important;margin:0!important}
#contractviewmodal section.contractnewclass h4.box-title{background:#364978!important;color:#fff!important;font-size:14px!important;font-weight:600!important;line-height:1.4!important;padding:11px 16px!important;margin:0!important;border:0!important;border-radius:0!important;height:auto!important}
#contractviewmodal .box{border:0!important;border-radius:0!important;box-shadow:none!important;margin:0!important;background:#fff!important;min-height:0!important}
#contractviewmodal section.contractnewclass>.row>.insidecolstyle>.box{padding:12px 16px 8px}
#contractviewmodal .box .box{padding:0}
#contractviewmodal .insiderows{overflow:hidden;padding:0!important}
#contractviewmodal .insiderows>.form-group,#contractviewmodal .insiderows .form-group{margin-bottom:12px;font-size:13px;color:#1e293b;min-height:0!important}
#contractviewmodal label{display:block;margin:0 0 2px;font-size:11px!important;font-weight:600!important;text-transform:uppercase;letter-spacing:.4px;color:#64748b!important}
/* inner cards (Unit Details / Owner / Renter) */
#contractviewmodal .alignmentinside2{padding:0 6px!important}
#contractviewmodal div.contractnewclass{border:1px solid #e3e8f0;border-radius:8px;overflow:hidden;margin:0 0 12px;min-height:0!important;height:auto!important;background:#fff}
#contractviewmodal div.contractnewclass h4.box-title{background:#eef2f9!important;color:#364978!important;font-size:13px!important;font-weight:700!important;padding:9px 14px!important;margin:0!important;border:0!important;border-bottom:1px solid #e3e8f0!important;border-radius:0!important}
#contractviewmodal div.contractnewclass .box{padding:10px 14px 4px}
/* list sections: header row + data rows in the same equal-width columns */
#contractviewmodal .gw-pv-head,#contractviewmodal [class*="classforview"]>div:not(.gw-ai-preview){display:flex;flex-wrap:nowrap;align-items:flex-start;width:100%;margin:0!important;float:none!important}
#contractviewmodal .gw-pv-head{background:#f8fafc;border:1px solid #e3e8f0;border-radius:6px 6px 0 0}
#contractviewmodal .gw-pv-head>*,#contractviewmodal [class*="classforview"]>div:not(.gw-ai-preview)>*{flex:1 1 0;min-width:0;width:auto!important;float:none!important;margin:0!important;padding:8px 10px!important;min-height:0!important;word-break:break-word}
#contractviewmodal .gw-pv-head>*{font-size:11px!important;font-weight:600;text-transform:uppercase;letter-spacing:.4px;color:#475569!important}
#contractviewmodal [class*="classforview"]>div:not(.gw-ai-preview){border:1px solid #eef1f5;border-top:0;font-size:13px;color:#1e293b;background:#fff}
#contractviewmodal [class*="classforview"]>div:not(.gw-ai-preview):last-child{border-radius:0 0 6px 6px}
#contractviewmodal .gw-pv-head+[class*="classforview"]:empty:after,#contractviewmodal .gw-pv-empty:empty:after{content:"No records";display:block;padding:10px;border:1px solid #eef1f5;border-top:0;border-radius:0 0 6px 6px;text-align:center;color:#94a3b8;font-size:12.5px}
#contractviewmodal .classforviewpayments{clear:both}
/* Auto Invoice preview inside the popup */
#contractviewmodal .gw-ai-preview{padding:0}
#contractviewmodal .gw-ai-group{border:1px solid #e3e8f0;border-radius:8px;padding:12px 14px;margin-bottom:10px;background:#fff}
#contractviewmodal .gw-ai-group h5{margin:0 0 8px;font-size:13px;font-weight:700;color:#364978}
#contractviewmodal .gw-ai-summary{gap:6px 10px}
#contractviewmodal .gw-ai-summary span{display:inline-block;padding:4px 10px;border-radius:6px;background:#f1f5f9;color:#1e293b;font-size:12.5px}
#contractviewmodal .gw-ai-summary b{font-weight:600;color:#475569}
#contractviewmodal .gw-ai-cap{margin:12px 0 6px;font-size:11px;font-weight:600;letter-spacing:.4px;color:#64748b}
#contractviewmodal .gw-ai-preview table{margin:0;border:1px solid #e3e8f0;background:#fff}
#contractviewmodal .gw-ai-preview th{background:#f8fafc!important;color:#475569!important;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.4px;border-color:#e3e8f0!important;padding:8px 10px!important}
#contractviewmodal .gw-ai-preview td{font-size:12.5px;color:#1e293b;border-color:#eef1f5!important;padding:8px 10px!important}
#contractviewmodal .gw-ai-off{margin:0 0 8px;padding:8px 12px;border-radius:6px;background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;font-size:12.5px}
/* footer */
#contractviewmodal .modal-footer{display:flex;justify-content:flex-end;gap:8px;background:#fff;border-top:1px solid #e3e8f0;padding:12px 20px}
#contractviewmodal .modal-footer:before,#contractviewmodal .modal-footer:after{display:none}
#contractviewmodal .modal-footer .btn{margin:0!important;min-width:104px;height:38px;padding:0 18px;border-radius:7px;font-size:13px;font-weight:600}
#contractviewmodal .modal-footer .btn i{margin-right:6px}
#contractviewmodal .modal-footer .btn-default{background:#fff;border:1px solid #cbd5e1;color:#334155}
#contractviewmodal .modal-footer .btn-default:hover{border-color:#364978;color:#364978;background:#f8fafc}
#contractviewmodal .modal-footer .btn-success{background:#16a34a;border-color:#16a34a;color:#fff}
#contractviewmodal .modal-footer .btn-success:hover{background:#15803d;border-color:#15803d}
@media (max-width:767px){#contractviewmodal .modal-dialog{width:auto;margin:10px}#contractviewmodal .modal-body{padding:10px}}
</style>
