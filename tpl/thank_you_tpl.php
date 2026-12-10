<?php

/**
 * @var string  $edit_survey_responses
 * @var SurveyToken  $objSurveyToken
 * 
 */

$company = AfwSession::currentCompany();
$survey_rand_num = rand(1, 4);
?>
<div class="survey-header">
      <div class="survey logo_company">
            <img src="../client-<?php echo $company ?>/logos/logo-company-<?php echo $company ?>.png" alt="" style="margin-top:1px;height:42px;width: 42px;">
      </div>
      <div class="survey titre_company">
            <img src="../client-<?php echo $company ?>/logos/title-company-<?php echo $company ?>.png" alt="" style="margin-top: 0px;width: 206px !important;height: 43px;border-radius: 0;margin-right: auto;margin-left: auto;">
      </div>
</div>
<div class="survey_bg survey survey<?php echo $survey_rand_num ?>">
      <div class="content_form_bg survey">
            <div class="content_big_title survey">استبانة تحسين جودة خدمة العملاء</div>

            <div class="success_hzm">
                  <div class="crm_success_message">تم تسجيل مشاركتكم بنجاح. <br><br>
                        نشكر لكم مساهمتكم <br>في تحسين جودة خدماتنا
                  </div>
                  <div class="signature">
                        <a class='crm suggestion survey <?php echo $edit_survey_responses ?>' href='i.php?cn=survey&mt=survey_request&tkn=<?php echo $objSurveyToken->getVal("survey_token") ?>'>تعديل المشاركة</a><br><br>
                        <a class='crm suggestion survey' href='customer_login.php'>خدمة تواصل معنا</a><br>
                        <br>المؤسسة العامة للتدريب التقني والمهني<br>


                  </div>

            </div>


      </div>
</div>