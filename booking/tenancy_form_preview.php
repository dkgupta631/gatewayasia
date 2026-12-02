<?php
include('../header.php');
if(!isset($_SESSION['objLogin'])) { header('Location: '.WEB_URL.'logout.php'); die(); }
function tenancy_preview($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function tenancy_upload_url($key) { global $data; return !empty($data[$key]) ? WEB_URL.'img/upload/tenancy_forms/'.rawurlencode($data[$key]) : ''; }
function tenancy_image($key) { $url = tenancy_upload_url($key); if(!$url) return ''; return '<img src="'.$url.'" style="max-width:100%;max-height:260px;" alt="'.tenancy_preview($key).'">'; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysql_query("SELECT * FROM tbl_tenancy_form WHERE tenancy_form_id='$id' LIMIT 1", $link);
$record = mysql_fetch_array($result); if(!$record) die('Tenancy form not found.');
$data = json_decode($record['form_data'], true); if(!is_array($data)) $data = array();
function tv($key) { global $data; return isset($data[$key]) ? tenancy_preview($data[$key]) : ''; }
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>booking/tenancy-form.css">
<style>
    .value {
        white-space: pre-line
    }
</style>
<section class="content">
    <div class="tenancy-actions"><a class=""
            href="<?php echo WEB_URL; ?>booking/tenancy_form.php?checklist_id=<?php echo (int)$record['checklist_id']; ?>">Edit
            Form</a><button class="btn btn-default" onclick="window.print();">Print</button></div>
    <div class="gateway-tenancy-document">
        <section class="gateway-tenancy-page" style="padding-bottom:15px;">
            <div class="gateway-tenancy-header">
                <div class="gateway-tenancy-title">租赁意向书 TENANCY FORM</div>
                <div class="gateway-tenancy-meta">
                    <div class="gateway-tenancy-meta-row">
                        <div class="gateway-tenancy-meta-left">日期（Date）：<span class="gateway-tenancy-highlight-inline">
                                <?php echo tv('form_date'); ?>
                            </span></div>
                        <div class="gateway-tenancy-meta-right">S/N: <span class="gateway-tenancy-highlight-inline">
                                <?php echo tv('form_number'); ?>
                            </span></div>
                    </div>
                </div>
            </div>
            <div class="gateway-tenancy-section-title">一、意向方信息（Parties' Information）</div>
            <table class="gateway-tenancy-table">
                <thead>
                    <tr>
                        <th>项目（Item）</th>
                        <th>业主（Landlord）</th>
                        <th>租户（Tenant）</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>姓名 / 名称<br><span class="gateway-tenancy-english">（Name）</span></td>
                        <td class="value">
                            <?php echo tv('landlord_name'); ?>
                        </td>
                        <td class="gateway-tenancy-highlight value">
                            <?php echo tv('tenant_name'); ?><br><span class="gateway-tenancy-english">Rep:
                                <?php echo tv('tenant_representative'); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>国籍<br><span class="gateway-tenancy-english">（Nationality）</span></td>
                        <td>
                            <?php echo tv('landlord_nationality'); ?>
                        </td>
                        <td class="gateway-tenancy-highlight">
                            <?php echo tv('tenant_nationality'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>公司注册编号<br><span class="gateway-tenancy-english">（Company Reg. No.）</span></td>
                        <td>
                            <?php echo tv('landlord_company_no'); ?>
                        </td>
                        <td class="gateway-tenancy-highlight">
                            <?php echo tv('tenant_company_no'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>税务注册编号<br><span class="gateway-tenancy-english">（VAT TIN No.）</span></td>
                        <td>
                            <?php echo tv('landlord_vat_no'); ?>
                        </td>
                        <td class="gateway-tenancy-highlight">
                            <?php echo tv('tenant_vat_no'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>联系地址<br><span class="gateway-tenancy-english">（Contact Address）</span></td>
                        <td class="value">
                            <?php echo tv('landlord_address'); ?>
                        </td>
                        <td class="gateway-tenancy-highlight value">
                            <?php echo tv('tenant_address'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>联系电话<br><span class="gateway-tenancy-english">（Contact Phone）</span></td>
                        <td>
                            <?php echo tv('landlord_phone'); ?>
                        </td>
                        <td class="gateway-tenancy-highlight">
                            <?php echo tv('tenant_phone'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>电子邮箱<br><span class="gateway-tenancy-english">（Email Address）</span></td>
                        <td>
                            <?php echo tv('landlord_email'); ?>
                        </td>
                        <td class="gateway-tenancy-highlight">
                            <?php echo tv('tenant_email'); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="gateway-tenancy-section-title">二、意向租赁物业信息（Intended Leased Premises Information）</div>
            <table class="gateway-tenancy-table">
                <tbody>
                    <tr>
                        <td>物业名称<br><span class="gateway-tenancy-english">Property Name</span></td>
                        <td>
                            <?php echo tv('property_name'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>具体楼层及单元<br><span class="gateway-tenancy-english">Floor &amp; Unit No.</span></td>
                        <td class="gateway-tenancy-highlight">
                            <?php echo tv('floor_no'); ?>F #
                            <?php echo tv('unit_no'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>地址<br><span class="gateway-tenancy-english">Address</span></td>
                        <td class="value">The Gateway Office Tower, Russian Federation Boulevard (St.110), Phum 10, Sangkat Phsar Depo 3, Khan Toul Kork, Phnom Penh, Cambodia.</td>
                    </tr>
                    <tr>
                        <td>建筑面积<br><span class="gateway-tenancy-english">Gross Floor Area</span></td>
                        <td class="gateway-tenancy-highlight">约
                            <?php echo tv('gross_floor_area'); ?> 平方米<br><span class="gateway-tenancy-english">Approx.
                                <?php echo tv('gross_floor_area'); ?> sqm
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>用途<br><span class="gateway-tenancy-english">Intended Use</span></td>
                        <td>
                            <?php if(tv('intended_use') === 'Other') { ?>其他（Other：<?php echo tv('other_use'); ?>）<?php } else { ?>办公（Office）<br>其他（Other：____________________________________）<?php } ?><br>（需符合建筑监管要求）
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="gateway-tenancy-section-title">三、租赁核心条款意向（Intended Core Lease Terms）</div>
            <table class="gateway-tenancy-table">
                <tbody>
                    <tr>
                        <td>Lease Term</td>
                        <td class="gateway-tenancy-highlight"><?php echo tv('lease_term_months'); ?> 个月，自 <?php echo tv('lease_start_date'); ?> 起 至 <?php echo tv('lease_end_date'); ?> 止<br><span class="gateway-tenancy-english"><?php echo tv('lease_term_months'); ?> months, From <?php echo tv('lease_start_date'); ?> to <?php echo tv('lease_end_date'); ?></span></td>
                    </tr>
                    <tr>
                        <td>Free Fitting-out Period</td>
                        <td class="gateway-tenancy-highlight"><?php echo tv('fitting_out_months'); ?> 个月，自 <?php echo tv('fitting_out_start_date'); ?> 起 至 <?php echo tv('fitting_out_end_date'); ?> 止<br><span class="gateway-tenancy-english"><?php echo tv('fitting_out_months'); ?> month(s), From <?php echo tv('fitting_out_start_date'); ?> to <?php echo tv('fitting_out_end_date'); ?></span></td>
                    </tr>
                    <tr>
                        <td>Rental Standard</td>
                        <td class="gateway-tenancy-highlight">每月 <?php echo tv('rent_amount'); ?> 美元<br><span class="gateway-tenancy-english">(USD <?php echo tv('rent_amount'); ?>/month) ($<?php echo tv('rent_per_sqm'); ?>/sqm)</span></td>
                    </tr>
                    <tr>
                        <td>Rental Payment Method</td>
                        <td class="gateway-tenancy-highlight value">
                            <?php echo tv('rental_payment_method'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Security Deposit</td>
                        <td class="gateway-tenancy-highlight">相当于 <?php echo tv('deposit_months'); ?> 个月租金，即 <?php echo tv('deposit_amount'); ?> 美元<br><span class="gateway-tenancy-english">Equivalent to <?php echo tv('deposit_months'); ?> months' rent, USD <?php echo tv('deposit_amount'); ?></span></td>
                    </tr>
                    <tr>
                        <td>Bank Account Details</td>
                        <td class="gateway-tenancy-highlight value">Account Name:
                            <?php echo tv('bank_account_name'); ?><br>Account No.:
                            <?php echo tv('bank_account_no'); ?><br>Bank Name:
                            <?php echo tv('bank_name'); ?><br>Bank Address:
                            <?php echo tv('bank_address'); ?><br>Swift Code:
                            <?php echo tv('swift_code'); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="gateway-tenancy-section-title">四、物业其他信息（Other Information）</div>
            <table class="gateway-tenancy-table">
                <tbody>
                    <tr>
                        <td>Management Fee</td>
                        <td class="gateway-tenancy-highlight">
                            <?php echo tv('management_fee_basis'); ?> Management Fee
                            <?php echo tv('management_fee_amount'); ?> USD/sqm
                        </td>
                    </tr>
                    <tr>
                        <td>Electricity Fee</td>
                        <td class="gateway-tenancy-highlight">
                            <?php echo tv('electricity_fee'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Water Fee</td>
                        <td>
                            <?php echo tv('water_fee'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Car Parking Fee</td>
                        <td class="value">
                            <?php echo tv('car_parking_fee'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Moto Parking Fee</td>
                        <td class="value">
                            <?php echo tv('moto_parking_fee'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Business Hours</td>
                        <td>
                            <?php echo tv('business_hours'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>A/C System</td>
                        <td class="value">
                            <?php echo tv('ac_system'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>A/C Operating Hours</td>
                        <td class="value">
                            <?php echo tv('ac_operating_hours'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Internet Service</td>
                        <td>
                            <?php echo tv('internet_service'); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>
        <section class="gateway-tenancy-page" style="padding-top:0; padding-bottom:15px;">
            <div class="gateway-tenancy-section-title">五、其他约定意向（Other Intended Agreements）</div>
            <div class="gateway-tenancy-numbered-item item-span">1. 租户承诺按约定用途使用物业，遵守相关法律法规及物业管理规定（The Tenant undertakes
                to use the premises for the intended purpose and comply with relevant laws, regulations and property
                management rules）。</div>
            <div class="gateway-tenancy-numbered-item item-span">2. 业主承诺租赁期内保障租户对物业的平静享用权（The Landlord undertakes to
                ensure the Tenant's quiet enjoyment of the premises during the lease term）。</div>
            <div class="gateway-tenancy-numbered-item item-span">3. 租户如违约将导致押金被没收，业主如违约将必须将押金退还（If the tenant defaults,
                the security deposit will be forfeited; if the landlord defaults, the security deposit must be
                returned）。</div>
            <div class="gateway-tenancy-numbered-item item-span">4. 双方同意后续正式租赁协议将基于本意向书核心条款及相关法律规定制定（Both parties agree
                that the subsequent formal tenancy agreement shall be formulated based on the core terms of this intent
                letter and relevant legal provisions）。</div>
            <div class="gateway-tenancy-numbered-item item-span">5. 本意向书自双方签字盖章之日起生效，有效期为 14 天，逾期未支付押金则本意向书自动失效（This
                intent letter shall take effect upon signature and seal by both parties, with a validity period of 14
                days. If no security deposit being placed within the period, this intent letter shall automatically
                become invalid）。</div>
            <div class="gateway-tenancy-numbered-item item-span">6. 本意向书为双方初步合意，具体权利义务以正式租赁协议为准（This intent letter is a
                preliminary agreement between both parties, and the specific rights and obligations shall be subject to
                the formal tenancy agreement）。</div>
            <div class="gateway-tenancy-numbered-item item-span value">
                <?php echo tv('additional_agreements'); ?>
            </div>
            <div class="gateway-tenancy-section-title">六、签署确认（Signature Confirmation）</div>
            <table class="gateway-tenancy-table gateway-tenancy-table-cs">
                <thead>
                    <tr>
                        <th style="width:50%;">业主（Landlord）</th>
                        <th style="width:50%;">租户（Tenant）</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="gateway-tenancy-signature-label">签字（Signature）：
                                <?php echo tv('landlord_signatory'); ?>
                            </div>
                        </td>
                        <td>
                            <div class="gateway-tenancy-signature-label">签字（Signature）：
                                <?php echo tv('tenant_signatory'); ?>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="gateway-tenancy-signature-label">日期（Date）：
                                <?php echo tv('landlord_signature_date'); ?>
                            </div>
                        </td>
                        <td>
                            <div class="gateway-tenancy-signature-label">日期（Date）：
                                <?php echo tv('tenant_signature_date'); ?>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="gateway-tenancy-signature-label">见证人（Witness）：
                                <?php echo tv('landlord_witness'); ?>
                            </div>
                        </td>
                        <td>
                            <div class="gateway-tenancy-signature-label">见证人（Witness）：
                                <?php echo tv('tenant_witness'); ?>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="gateway-tenancy-remarks">
                <div class="gateway-tenancy-remarks-title">备注（Remarks）</div>
                <div class="gateway-tenancy-remark-item item-span"><span class="count">1.</span>
                    本意向书一式两份，甲乙双方各执一份，具有同等法律效力<br><span class="gateway-tenancy-english">（This intent letter is made in
                        duplicate, with each party holding one copy, having the same legal effect）。</span></div>
                <div class="gateway-tenancy-remark-item item-span"><span class="count">2.</span>
                    未尽事宜，双方可另行协商并签署补充条款<br><span class="gateway-tenancy-english">（Matters not covered herein may be
                        negotiated separately by both parties and supplemented by signed addendums）。</span></div>
                <div class="gateway-tenancy-remark-item value">
                    <?php echo tv('remarks'); ?>
                </div>
            </div>
        </section>
        <section class="gateway-tenancy-page" style="padding-top:10px;">
            <div class="gateway-tenancy-layout-title">租赁单位 Leased Units</div>
            <div class="gateway-tenancy-layout-box value">
                <?php if(tenancy_upload_url('leased_units_layout')) { ?><a target="_blank"
                    href="<?php echo tenancy_upload_url('leased_units_layout'); ?>">Insert layout plan</a>
                <?php } else { ?>Insert layout plan
                <?php } ?>
            </div>
            <div class="gateway-tenancy-document-title">Tenant Document</div>
            <div class="gateway-tenancy-layout-box value">
                <?php if(tenancy_upload_url('tenant_document')) { ?><a target="_blank"
                    href="<?php echo tenancy_upload_url('tenant_document'); ?>">Insert tenant registration details</a>
                <?php } else { ?>Insert tenant registration details
                <?php } ?>
            </div>
            <div class="gateway-tenancy-photo-grid">
                <div class="gateway-tenancy-photo-cell">
                    <div class="gateway-tenancy-photo-box value">
                        <?php echo tenancy_image('photo_1'); ?>
                    </div>
                </div>
                <div class="gateway-tenancy-photo-cell">
                    <div class="gateway-tenancy-photo-box value">
                        <?php echo tenancy_image('photo_2'); ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>
<?php include('../footer.php'); ?>
