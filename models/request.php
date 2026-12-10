<?php
// ALTER TABLE c0crm.request add status_action_enum smallint DEFAULT NULL AFTER status_id
// use PhpOffice\PhpSpreadsheet\Reader\Xls\ErrorCode;

class Request extends CrmObject
{
    /**
     * @var Response
     */
    private $theLastResponse = null;
    public $itemsMethodExec = [];

    public function __construct()
    {
        parent::__construct("request", "id", "crm");
        CrmRequestAfwStructure::initInstance($this);
    }


    public static $REQUEST_CODE_LENGTH = 7;

    public static $MY_ATABLE_ID = 3569;
    // إجراء إحصائيات حول الطلبات الالكترونية 
    public static $BF_STATS_REQUEST = 103685;
    // إدارة الطلبات الالكترونية 
    public static $BF_QEDIT_REQUEST = 103680;
    // إنشاء طلب الكتروني 
    public static $BF_EDIT_REQUEST = 103679;
    // الاستعلام عن طلب الكتروني 
    public static $BF_QSEARCH_REQUEST = 103684;
    // البحث في الطلبات الالكترونية 
    public static $BF_SEARCH_REQUEST = 103683;
    // عرض تفاصيل طلب الكتروني 
    public static $BF_DISPLAY_REQUEST = 103682;
    // مسح طلب الكتروني 
    public static $BF_DELETE_REQUEST = 103681;


    public static $JOB_ROLE_CRM_SUPERVISOR = 107;
    public static $JOB_ROLE_CRM_INVESTIGATOR = 117;



    // BALAGH - بلاغ
    public static $REQUEST_TYPE_BALAGH = 18;


    // COMPLAINT - شكوى  
    public static $REQUEST_TYPE_COMPLAINT = 3;

    // ENQUIRY - استفسار  
    public static $REQUEST_TYPE_ENQUIRY = 2;

    // GRIEVANCE - تظلم  
    public static $REQUEST_TYPE_GRIEVANCE = 4;

    // HI - تصعيد  
    public static $REQUEST_TYPE_HI = 5;


    // SUGGESTION - اقتراح  
    public static $REQUEST_TYPE_SUGGESTION = 13;

    // SUPPORT - طلب دعم فني  
    public static $REQUEST_TYPE_SUPPORT = 12;

    // REQUEST - طلب  
    public static $REQUEST_TYPE_REQUEST = 1;


    // NEW -  مسودة طلب جديد  
    public static $REQUEST_STATUS_DRAFT = 1;

    // MISSED_INFO -  عودة للعميل لاستكمال البيانات
    public static $REQUEST_STATUS_MISSED_INFO = 101;

    // MISSED_FILES -  عودة للعميل لاستكمال المرفقات
    public static $REQUEST_STATUS_MISSED_FILES = 102;

    // SENT - طلب مرسل  للتحقيق
    public static $REQUEST_STATUS_SENT = 2;


    // ASSIGNED - تم اسناده للموظف المختص
    public static $REQUEST_STATUS_ASSIGNED = 201;

    // REDIRECT - طلب إعادة التحويل  
    public static $REQUEST_STATUS_REDIRECT = 3;

    // RESPONSE UNDER REVISION - تدقيق الاجابة
    public static $REQUEST_STATUS_RESPONSE_UNDER_REVISION = 301;

    // ONGOING - طلب تحت الإنجاز - جاري العمل
    public static $REQUEST_STATUS_ONGOING = 4;

    // DONE - تمت الإجابة  
    public static $REQUEST_STATUS_DONE = 5;

    // CANCELED - طلب ملغى  
    public static $REQUEST_STATUS_CANCELED = 6;

    // CLOSED - طلب مغلق  
    public static $REQUEST_STATUS_CLOSED = 7;

    // REJECTED - طلب مستبعد  
    public static $REQUEST_STATUS_REJECTED = 8;

    // IGNORED - طلب تم تجاهله  
    public static $REQUEST_STATUS_IGNORED = 9;

    public static $REQUEST_STATUSES_NO_NEED_ASSIGN = "1,5,6,7,8,9,101,102";

    public static $REQUEST_STATUSES_ONGOING_SUPERVISOR = "2,3,301";

    public static $REQUEST_STATUSES_ONGOING_INVESTIGATOR = "201,4";

    public static $REQUEST_STATUSES_WAITING_CUSTOMER = "1,101,102";

    public static $REQUEST_STATUSES_ONGOING_ALL = "101,102,2,201,3,301,4";

    public static $REQUEST_STATUSES_ONGOING_TVTC = "2,201,3,301,4";

    public static $REQUEST_STATUSES_ASSIGNED_ONLY = "2,201";

    public static $REQUEST_STATUSES_FINISHED = "5,6,7,8,9";

    public static $REQUEST_STATUSES_DONE = "5,7";

    public static $REQUEST_STATUSES_INTERNAL = "3,301,9";

    public static $REQUEST_STATUSES_ABORTED = "6,8,9"; // canceled or rejected or ignored


    public static $PUB_METHODS = array(
        "resetRequestNew" => array(
            'title' => "إرجاع إلى حالة مسودة",
            'confirmation_needed' => true,
            'confirmation_warning' => "هذا الإجراء غير قابل للرجوع إلى الخلف",
            'confirmation_question' => "هل أنت متأكد أنك تريد إرجاع الطلب إلى حالة مسودة ؟",
            'color' => "yellow"
        ),


        "approveResponse" => array(
            'title' => "اعتماد الاجابة الأخيرة",
            'confirmation_needed' => true,
            'confirmation_warning' => "هذا الإجراء غير قابل للرجوع إلى الخلف",
            'confirmation_question' => "هل أنت متأكد أنك تريد اعتماد الاجابة الأخيرة للمنسق ؟",
            'color' => "green"
        ),

        "unCloseRequest" => array(
            'title' => "الغاء اغلاق الطلب",
            'confirmation_needed' => true,
            'confirmation_warning' => "---------------------",
            'confirmation_question' => "هل أنت متأكد أنك تريد إرجاع الطلب إلى حالة جاري العمل ؟",
            'color' => "red"
        ),

        "sendRequest" => array(
            'title' => "إرسال/إرجاع الطلب إلى خدمة العملاء",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => "",
            'color' => "blue"
        ),

        "startRequest" => array(
            'title' => "بدء العمل على الطلب",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => ""
        ),

        "refreshRequest" => array(
            'title' => "تحديث بيانات الطلب",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => "",
            'color' => "blue"
        ),

        "assignRequest" => array(
            'items' => 'getInvestigators',
            'title' => "إسناد الطلب إلى [item]",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => ""
        ),

        "redirectRequest" => array(
            'title' => "طلب إعادة توجيه لعدم الإختصاص",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => "",
            'color' => "yellow"
        ),

        "returnRequestToInvestigator" => array(
            'title' => "إعادة الطلب إلى المنسق",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => "",
            'color' => "green"
        ),

        "doneRequest"   => array(
            'title' => "تحويل إلى طلب منجز",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => ""
        ),

        "cancelRequest" => array(
            'title' => "إلغاء الطلب بناء على رغبة العميل",
            'confirmation_needed' => true,
            'confirmation_warning' => "",
            'confirmation_question' => "سيتم إلغاء هذا الطلب : <br><span>[request_title]</span>.<br> هل أنت متأكد؟",
            'tooltip' => 'انتبه : يستخدم فقط بطلب من العميل ويخضع لعمليات تتبع الأثر',
            'color' => "red"
        ),

        "closeRequest"  => array(
            'title' => "غلق الطلب",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => "",
            'tooltip' => 'يترتب على غلق الطلب منع العميل من مزيد التعليق أو الاستفسار حول هذا الطلب ويتحول مباشرة الى اجراءات الاستبيان عن رضا العميل',
            'color' => "yellow"
        ),

        "rejectRequest" => array(
            'title' => "رفض الطلب",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => "",
            'color' => "orange"
        ),

        "ignoreRequest" => array(
            'title' => "إهمال الطلب",
            'confirmation_needed' => false,
            'confirmation_warning' => "",
            'confirmation_question' => "",
            'color' => "red"
        ),

        "removeLastResponse" =>  array(
            'title' => "حذف آخر ردودي",
            'confirmation_needed' => true,
            'confirmation_warning' => "انتبه : يستخدم فقط للضرورة ويخضع لعمليات تتبع الأثر",
            'confirmation_question' => "سيتم حذف آخر رد . هل أنت متأكد ؟",
            'tooltip' => 'انتبه : يستخدم فقط للضرورة ويخضع لعمليات تتبع الأثر',
            'color' => "red"
        ),


    );

    public static $STATUS_MAP = array(
        0 => array(
            "submitRequest" => "iamTheCustomer",
            "refreshRequest" => "goOn",
            "approveResponse" => array(false, "needResponseApproval", "iamTheSupervisor"),
            "removeLastResponse" => "goOn",
        ),

        // NEW -  مسودة طلب جديد  $REQUEST_STATUS_DRAFT = 1; 
        1 => array(
            "resetRequestNew" => "neverDoThisNow",
            "sendRequest" => array(true, "iamTheCustomer", "iamTheInvestigator", "iamTheSupervisor"),
            "assignRequest" => "iamTheSupervisor",
            "startRequest" => "neverDoThisNow",
            "redirectRequest" => "neverDoThisNow",
            "returnRequestToInvestigator" => "neverDoThisNow",
            "doneRequest" => "iResponded",
            "cancelRequest" => array(true, "iamTheCustomer", "iamTheApprovedInvestigator", "iamTheSupervisor"),
            "closeRequest"  => array(false, "isDone", "iamTheSupervisor"),
            "rejectRequest" => "iamTheSupervisor",
            "ignoreRequest" => "neverDoThisNow",
            "refreshRequest" => "goOn",
            "removeLastResponse" => "goOn",
        ),


        // SENT - طلب مرسل  للتحقيق $REQUEST_STATUS_SENT = 2; 
        2 => array(
            "resetRequestNew" => array(true, "iamTheCustomer"),
            "assignRequest" => "iamTheSupervisor",
            "startRequest" => array(true, "iamTheInvestigator", "iamTheSupervisor"),
            "redirectRequest" => "iamTheInvestigator",
            "returnRequestToInvestigator" => "neverDoThisNow",
            "doneRequest" => array(false, "iResponded", "iamTheInvestigator"),
            "cancelRequest" => array(true, "iamTheCustomer", "iamTheApprovedInvestigator", "iamTheSupervisor"),
            "closeRequest" => array(false, "isDone", "iamTheSupervisor"),
            "rejectRequest" => "iamTheSupervisor",
            "ignoreRequest" => "neverDoThisNow",
            "refreshRequest" => "goOn",
            "removeLastResponse" => "iamLastResponderOrSuperAdmin",
        ),

        // REDIRECT - طلب إعادة التحويل  $REQUEST_STATUS_REDIRECT = 3; 
        3 => array(
            "resetRequestNew" => "neverDoThisNow",
            "assignRequest" => "iamTheSupervisor",
            "approveResponse" => array(false, "needResponseApproval", "iamTheSupervisor"),
            "redirectRequest" => "neverDoThisNow",
            "returnRequestToInvestigator" => "neverDoThisNow",
            "doneRequest" => "iResponded",
            "cancelRequest" => array(true, "iamTheCustomer", "iamTheApprovedInvestigator", "iamTheSupervisor"),
            "closeRequest" => array(false, "isDone", "iamTheSupervisor"),
            "rejectRequest" => "iamTheSupervisor",
            "ignoreRequest" => "neverDoThisNow",
            "refreshRequest" => "goOn",
            "removeLastResponse" => "iamLastResponderOrSuperAdmin",
        ),


        // ONGOING - طلب تحت الإنجاز - جاري العمل $REQUEST_STATUS_ONGOING = 4;
        4 => array(
            "resetRequestNew" => "neverDoThisNow",
            "assignRequest" => "iamTheSupervisor", // array(false, "iamTheSupervisor", "iamTheInvestigator"),
            "redirectRequest" => array(false, "iamTheInvestigator", "iamTheApprovedInvestigatorOrNeverRedirectedThisRequest"),
            "returnRequestToInvestigator" => "neverDoThisNow",
            "doneRequest" => array(false, "iResponded", "iamTheInvestigator"),
            "cancelRequest" => array(true, "iamTheApprovedInvestigator", "iamTheSupervisor"),
            "closeRequest" => "neverDoThisNow",
            "rejectRequest" => "iamTheSupervisor",
            "ignoreRequest" => "neverDoThisNow",
            "refreshRequest" => "goOn",
            "removeLastResponse" => "iamLastResponderOrSuperAdmin",
        ),

        // DONE - تمت الإجابة   $REQUEST_STATUS_DONE = 5;              
        5 => array(
            "resetRequestNew" => "iamTheSuperAdmin",
            "assignRequest" => "neverDoThisNow",
            "redirectRequest" => "neverDoThisNow",
            "returnRequestToInvestigator" => array(false, "isAssigned", "iamTheSupervisor"),
            "doneRequest" => "neverDoThisNow",
            "cancelRequest" => array(true, "iamTheCustomer", "iamTheApprovedInvestigator", "iamTheSupervisor"),
            "closeRequest" => array(false, "isDone", "iamTheSupervisor"),
            "rejectRequest" => "iamTheSupervisor",
            "ignoreRequest" => "neverDoThisNow",
            "refreshRequest" => "goOn",
            "removeLastResponse" => "iamLastResponderOrSuperAdmin",
        ),

        // CANCELED - طلب ملغى   $REQUEST_STATUS_CANCELED = 6;               
        6 => array(
            "resetRequestNew" => "canResetAsNew",
            "assignRequest" => "neverDoThisNow",
            "redirectRequest" => "neverDoThisNow",
            "returnRequestToInvestigator" => array(false, "isAssigned", "iamTheSupervisor"),
            "doneRequest" => array(false, "iResponded", "iamTheInvestigator"),
            "cancelRequest" => "neverDoThisNow",
            "closeRequest" => array(false, "isDone", "iamTheSupervisor"),
            "rejectRequest" => "iamTheSupervisor",
            "ignoreRequest" => "neverDoThisNow",
            "refreshRequest" => "goOn",
            "removeLastResponse" => "iamLastResponderOrSuperAdmin",
        ),





        // CLOSED - طلب مغلق   $REQUEST_STATUS_CLOSED = 7; 
        7 => array(
            "resetRequestNew" => "iamTheSuperAdmin",
            "assignRequest" => "neverDoThisNow",
            "redirectRequest" => "neverDoThisNow",
            "returnRequestToInvestigator" => "neverDoThisNow",
            "doneRequest" => "neverDoThisNow",
            "cancelRequest" => "neverDoThisNow",
            "closeRequest" => "neverDoThisNow",
            "unCloseRequest" => "iamTheSupervisor",
            "rejectRequest" => "neverDoThisNow",
            "ignoreRequest" => "neverDoThisNow",
            "refreshRequest" => "goOn",
        ),


        // REJECTED - طلب مستبعد  $REQUEST_STATUS_REJECTED = 8; 
        8 => array(
            "resetRequestNew" => "iamTheSupervisor",
            "assignRequest" => "neverDoThisNow",
            "redirectRequest" => "neverDoThisNow",
            "returnRequestToInvestigator" => "neverDoThisNow",
            "doneRequest" => "neverDoThisNow",
            "cancelRequest" => "neverDoThisNow",
            "closeRequest" => "neverDoThisNow",
            "rejectRequest" => "neverDoThisNow",
            "ignoreRequest" => "neverDoThisNow",
            "refreshRequest" => "goOn",
        ),


        // IGNORED - طلب تم تجاهله  $REQUEST_STATUS_IGNORED = 9;                                             
        9 => array(
            "resetRequestNew" => "iamTheSupervisor",
            "assignRequest" => "neverDoThisNow",
            "redirectRequest" => "neverDoThisNow",
            "returnRequestToInvestigator" => "neverDoThisNow",
            "doneRequest" => "neverDoThisNow",
            "cancelRequest" => "neverDoThisNow",
            "closeRequest" => "neverDoThisNow",
            "rejectRequest" => "neverDoThisNow",
            "ignoreRequest" => "neverDoThisNow",
            "refreshRequest" => "goOn",
        ),
    );

    public function neverDoThisNow()
    {
        return false;
    }

    public function goOn()
    {
        return true;
    }

    public function always()
    {
        return true;
    }



    public static $DATABASE        = "";
    public static $MODULE            = "crm";
    public static $TABLE            = "request";
    public static $DB_STRUCTURE = null;


    public static $STATS_CONFIG = array(
        "gs001" => array(
            "STATS_WHERE" => "active = 'Y' and request_date >= [date_start_perf]", // we should keep this condition (means max period and can be smaller by sfilter) otherwise OutOfMmory
            /*
            'SFILTER' => ['request_date' => ['operator'=>'between', 
                                  'val1' => '::request_date_min', 
                                  'val2' => '::request_date_max',
                                  'run'  => true]
                        ],*/
            "URL_SETTINGS" => "main.php?Main_Page=afw_mode_edit.php&cl=CrmOrgunit&id=80&currmod=crm&currstep=5",
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "REPEAT_TITLES_NB_ROWS" => 10,
            "FOOTER_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array(
                    "COLUMN" => "orgunit_id",
                    "DISPLAY-FORMAT" => "decode",
                    "FOOTER_SUM_TITLE" => "الإجمــالـي",
                    "URL" => "main.php?Main_Page=afw_mode_edit.php&cl=CrmOrgunit&key=[orgunit_id_value]&currmod=crm&currstep=3"
                ),
            ),
            "DISPLAY_COLS" => array(
                1 => array("COLUMN" => "is_request", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_request", "FOOTER_SUM" => true),
                2 => array("COLUMN" => "is_enquiry", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_enquiry", "FOOTER_SUM" => true),
                3 => array("COLUMN" => "is_complaint", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_complaint", "FOOTER_SUM" => true),
                4 => array("COLUMN" => "is_suggestion", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_suggestion", "FOOTER_SUM" => true),
                5 => array("COLUMN" => "is_support", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_support", "FOOTER_SUM" => true),
                6 => array("COLUMN" => "id", "GROUP-FUNCTION" => "count", "SHOW-NAME" => "count_request", "FOOTER_SUM" => true),
                7 => array(
                    "COLUMN" => "is_done",
                    "COLUMN_IS_FORMULA" => false,
                    "GROUP-FUNCTION" => "sum",
                    "SHOW-NAME" => "is_done",
                    "FOOTER_SUM" => true
                ),
                8 => array(
                    "COLUMN" => "is_late",
                    "COLUMN_IS_FORMULA" => false,
                    "GROUP-FUNCTION" => "sum",
                    "SHOW-NAME" => "is_late",
                    "FOOTER_SUM" => true,
                    "URL" => "main.php?Main_Page=afw_mode_edit.php&cl=CrmOrgunit&key=[orgunit_id_value]&currmod=crm&currstep=3"
                ),
                9 => array(
                    "COLUMN" => "is_ongoing",
                    "COLUMN_IS_FORMULA" => false,
                    "GROUP-FUNCTION" => "sum",
                    "SHOW-NAME" => "is_ongoing",
                    "FOOTER_SUM" => true,
                    "URL" => "main.php?Main_Page=afw_mode_edit.php&cl=CrmOrgunit&key=[orgunit_id_value]&currmod=crm&currstep=3"
                ),
            ),

            "FORMULA_COLS" => array(
                0 => array("SHOW-NAME" => "perf", "METHOD" => "getPerf"),
            ),

            "OPTIONS" => array(
                "perf" => array('count_request' => true, 'is_done' => true, 'is_late' => true, 'is_ongoing' => true, 'perf' => true),
                "MAX_MEMORY_BY_REQUEST" => 400000000,
                "processLourd" => true,
            ),
            // "SUPER_HEADER"=>array(0=>array("colspan"=>3, "title"=>""), 1=>array("colspan"=>2, "title"=>"year_36"), 2=>array("colspan"=>2, "title"=>"year_37"),
            //                      3=>array("colspan"=>2, "title"=>"year_38"), 4=>array("colspan"=>2, "title"=>"year_39"), 5=>array("colspan"=>2, "title"=>"year_40"), ),

        ),

        "gs002" => array(
            "STATS_WHERE" => "active = 'Y' and status_id in (2,201,3,301,4)", // 
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "orgunit_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "DISPLAY_COLS" => array(
                1 => array("COLUMN" => "is_request", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_request", "FOOTER_SUM" => true),
                2 => array("COLUMN" => "is_enquiry", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_enquiry", "FOOTER_SUM" => true),
                3 => array("COLUMN" => "is_complaint", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_complaint", "FOOTER_SUM" => true),
                4 => array("COLUMN" => "is_suggestion", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_suggestion", "FOOTER_SUM" => true),
                5 => array("COLUMN" => "is_support", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_support", "FOOTER_SUM" => true),
                6 => array("COLUMN" => "id", "GROUP-FUNCTION" => "count", "SHOW-NAME" => "count_request", "FOOTER_SUM" => true),
                7 => array("COLUMN" => "request_done", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "request_done", "FOOTER_SUM" => true),
                8 => array("COLUMN" => "request_late", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "request_late", "FOOTER_SUM" => true),
                9 => array("COLUMN" => "request_ongoing", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "request_ongoing", "FOOTER_SUM" => true),
            ),
            /*
                               "FORMULA_COLS"=>array(
                                               0 => array("SHOW-NAME"=>"perf", "METHOD"=>"getPerf"),
                               ),                   
*/
            "OPTIONS" => array(
                "perf" => array('count_request' => true, 'request_done' => true, 'request_late' => true, 'request_ongoing' => true, 'perf' => true),
            ),
            // "SUPER_HEADER"=>array(0=>array("colspan"=>3, "title"=>""), 1=>array("colspan"=>2, "title"=>"year_36"), 2=>array("colspan"=>2, "title"=>"year_37"),
            //                      3=>array("colspan"=>2, "title"=>"year_38"), 4=>array("colspan"=>2, "title"=>"year_39"), 5=>array("colspan"=>2, "title"=>"year_40"), ),

        ),

        "os003" => array(
            "STATS_WHERE" => "active = 'Y' and request_date between '14450101' and '14450630'", //  
            'SFILTER' => ['request_date' => true],
            "URL_SETTINGS" => "main.php?Main_Page=afw_mode_edit.php&cl=CrmOrgunit&id=80&currmod=crm&currstep=5",
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "orgunit_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "DISPLAY_COLS" => array(
                1 => array("COLUMN" => "is_request", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_request", "FOOTER_SUM" => true),
                2 => array("COLUMN" => "is_enquiry", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_enquiry", "FOOTER_SUM" => true),
                3 => array("COLUMN" => "is_complaint", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_complaint", "FOOTER_SUM" => true),
                4 => array("COLUMN" => "is_suggestion", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_suggestion", "FOOTER_SUM" => true),
                5 => array("COLUMN" => "is_support", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_support", "FOOTER_SUM" => true),
                6 => array("COLUMN" => "id", "GROUP-FUNCTION" => "count", "SHOW-NAME" => "count_request", "FOOTER_SUM" => true),
            ),

            "FORMULA_COLS" => array(
                //0 => array("SHOW-NAME"=>"perf", "METHOD"=>"getPerf"),
            ),

            /*"OPTIONS" => array(
                                "perf"=> array('count_request' => true, 'request_done' => true, 'request_late' => true, 'request_ongoing' => true, 'perf'=>true),
                                      ),*/
            // "SUPER_HEADER"=>array(0=>array("colspan"=>3, "title"=>""), 1=>array("colspan"=>2, "title"=>"year_36"), 2=>array("colspan"=>2, "title"=>"year_37"),
            //                      3=>array("colspan"=>2, "title"=>"year_38"), 4=>array("colspan"=>2, "title"=>"year_39"), 5=>array("colspan"=>2, "title"=>"year_40"), ),

        ),


        "gs003" => array(
            "STATS_WHERE" => "active = 'Y'", //  
            'SFILTER' => ['request_date' => true],
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "SQL_GROUP_BY" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "orgunit_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
                1 => array("COLUMN" => "request_type_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "CROSS_STATS_COLS" => ["row" => "orgunit_id", "col" => "request_type_id", "val" => 'count_request'],

            "DISPLAY_COLS" => array(
                "count_request" => array("COLUMN" => "count_request", "SQL_FORMULA" => "count(id)", "SHOW-NAME" => "count_request", "ROW_SUM" => true, "COL_SUM" => true),
            ),

            "FORMULA_COLS" => array(
                //0 => array("SHOW-NAME"=>"perf", "METHOD"=>"getPerf"),
            ),

            /*"OPTIONS" => array(
                                "perf"=> array('count_request' => true, 'request_done' => true, 'request_late' => true, 'request_ongoing' => true, 'perf'=>true),
                                      ),*/
            // "SUPER_HEADER"=>array(0=>array("colspan"=>3, "title"=>""), 1=>array("colspan"=>2, "title"=>"year_36"), 2=>array("colspan"=>2, "title"=>"year_37"),
            //                      3=>array("colspan"=>2, "title"=>"year_38"), 4=>array("colspan"=>2, "title"=>"year_39"), 5=>array("colspan"=>2, "title"=>"year_40"), ),

        ),

        "gs004" => array(
            "STATS_WHERE" => "active = 'Y' and status_id not in (5,6,7,8,9,1,101,102,2,3,301) and request_date >= [date_limit_late]", //  
            // 'SFILTER' => ['request_date' => true],
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "SQL_GROUP_BY" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "orgunit_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
                1 => array("COLUMN" => "status_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "CROSS_STATS_COLS" => ["row" => "orgunit_id", "col" => "status_id", "filtercol" => "id not in (5,6,7,8,9,1,101,102,2,3,301)", "val" => 'count_request', 'bigcol' => 'who_enum', 'bigcolisformula' => true],

            "DISPLAY_COLS" => array(
                "count_request" => array("COLUMN" => "count_request", "SQL_FORMULA" => "count(id)", "SHOW-NAME" => "count_request", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                //0 => array("SHOW-NAME"=>"perf", "METHOD"=>"getPerf"),
            ),


        ),


        "gs005" => array(
            "STATS_WHERE" => "active = 'Y' and employee_id> 0 and status_id not in (5,6,7,8,9,1,101,102,2,3,301) and request_date >= [date_limit_late]", //  
            // 'SFILTER' => ['request_date' => true],
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "SQL_GROUP_BY" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "employee_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
                1 => array("COLUMN" => "status_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "CROSS_STATS_COLS" => ["row" => "employee_id", "col" => "status_id", "filtercol" => "id not in (5,6,7,8,9,1,101,102,2,3,301)", "val" => 'count_request', 'bigcol' => 'who_enum', 'bigcolisformula' => true],

            "DISPLAY_COLS" => array(
                "count_request" => array("COLUMN" => "count_request", "SQL_FORMULA" => "count(id)", "SHOW-NAME" => "count_request", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                //0 => array("SHOW-NAME"=>"perf", "METHOD"=>"getPerf"),
            ),


        ),


        "os005" => array(
            "STATS_WHERE" => "active = 'Y' and status_id = 7 and request_date >= '14470101'", // 
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "GROUP_SEP" => ".",
            "SQL_GROUP_BY" => true,
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "orgunit_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "DISPLAY_COLS" => array(
                1 => array("COLUMN" => "satisfied",   "SQL_FORMULA" => "sum(IF(service_satisfied='Y',1,0))", "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_satisfied", "FOOTER_SUM" => true),
                2 => array("COLUMN" => "unsatisfied", "SQL_FORMULA" => "sum(IF(service_satisfied='N',1,0))", "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_not_satisfied", "FOOTER_SUM" => true),
                3 => array("COLUMN" => "indifferent", "SQL_FORMULA" => "sum(IF(service_satisfied='W',1,0))", "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_indifferent", "FOOTER_SUM" => true),
            ),

            "FORMULA_COLS" => array(
                //0 => array("SHOW-NAME"=>"perf", "METHOD"=>"getPerf"),
            ),


        ),

        "gs006" => array(
            "STATS_WHERE" => "active = 'Y'", // and status_id in (101,102,2,201,3,301,4)   and request_date between [date_start_stats] and [date_end_stats]
            'SFILTER' => ['request_date' => true],
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "SQL_GROUP_BY" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "orgunit_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
                1 => array("COLUMN" => "status_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "CROSS_STATS_COLS" => ["row" => "orgunit_id", "col" => "status_id", "val" => 'count_request', 'bigcol' => 'who_enum', 'bigcolisformula' => true],

            "DISPLAY_COLS" => array(
                "count_request" => array("COLUMN" => "count_request", "SQL_FORMULA" => "count(id)", "SHOW-NAME" => "count_request", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                //0 => array("SHOW-NAME"=>"perf", "METHOD"=>"getPerf"),
            ),


        ),


        "gs007" => array(
            "STATS_WHERE" => "orgunit_id = [getted_orgunit_id] and active = 'Y' and request_date >= [date_start_perf] and status_id in (201,4)", // 
            "URL_SETTINGS" => "main.php?Main_Page=afw_mode_edit.php&cl=CrmOrgunit&id=80&currmod=crm&currstep=5",
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "employee_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "DISPLAY_COLS" => array(
                1 => array("COLUMN" => "is_request", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_request", "FOOTER_SUM" => true),
                2 => array("COLUMN" => "is_enquiry", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_enquiry", "FOOTER_SUM" => true),
                3 => array("COLUMN" => "is_complaint", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_complaint", "FOOTER_SUM" => true),
                4 => array("COLUMN" => "is_suggestion", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_suggestion", "FOOTER_SUM" => true),
                5 => array("COLUMN" => "is_support", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_support", "FOOTER_SUM" => true),
                6 => array("COLUMN" => "id", "GROUP-FUNCTION" => "count", "SHOW-NAME" => "count_request", "FOOTER_SUM" => true),
                7 => array("COLUMN" => "request_done", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "request_done", "FOOTER_SUM" => true),
                8 => array("COLUMN" => "request_late", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "request_late", "FOOTER_SUM" => true),
                9 => array("COLUMN" => "request_ongoing", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "request_ongoing", "FOOTER_SUM" => true),
            ),

            "FORMULA_COLS" => array(
                0 => array("SHOW-NAME" => "perf", "METHOD" => "getPerf"),
            ),

            "OPTIONS" => array(
                "perf" => array('count_request' => true, 'request_done' => true, 'request_late' => true, 'request_ongoing' => true, 'perf' => true),
                "MAX_MEMORY_BY_REQUEST" => 400000000,
                "processLourd" => true,
            ),
            // "SUPER_HEADER"=>array(0=>array("colspan"=>3, "title"=>""), 1=>array("colspan"=>2, "title"=>"year_36"), 2=>array("colspan"=>2, "title"=>"year_37"),
            //                      3=>array("colspan"=>2, "title"=>"year_38"), 4=>array("colspan"=>2, "title"=>"year_39"), 5=>array("colspan"=>2, "title"=>"year_40"), ),

        ),

        "gs008" => array(
            "STATS_WHERE" => "orgunit_id = [getted_orgunit_id] and active = 'Y' and request_date >= [date_start_perf] and status_id in (2,3,301)", // 
            "URL_SETTINGS" => "main.php?Main_Page=afw_mode_edit.php&cl=CrmOrgunit&id=80&currmod=crm&currstep=5",
            "DISABLE-VH" => true,
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "supervisor_id", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "DISPLAY_COLS" => array(
                1 => array("COLUMN" => "is_request", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_request", "FOOTER_SUM" => true),
                2 => array("COLUMN" => "is_enquiry", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_enquiry", "FOOTER_SUM" => true),
                3 => array("COLUMN" => "is_complaint", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_complaint", "FOOTER_SUM" => true),
                4 => array("COLUMN" => "is_suggestion", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_suggestion", "FOOTER_SUM" => true),
                5 => array("COLUMN" => "is_support", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "is_support", "FOOTER_SUM" => true),
                6 => array("COLUMN" => "id", "GROUP-FUNCTION" => "count", "SHOW-NAME" => "count_request", "FOOTER_SUM" => true),
                7 => array("COLUMN" => "request_done", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "request_done", "FOOTER_SUM" => true),
                8 => array("COLUMN" => "request_late", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "request_late", "FOOTER_SUM" => true),
                9 => array("COLUMN" => "request_ongoing", "COLUMN_IS_FORMULA" => true, "GROUP-FUNCTION" => "sum", "SHOW-NAME" => "request_ongoing", "FOOTER_SUM" => true),
            ),

            "FORMULA_COLS" => array(
                0 => array("SHOW-NAME" => "perf", "METHOD" => "getPerf"),
            ),

            "OPTIONS" => array(
                "perf" => array('count_request' => true, 'request_done' => true, 'request_late' => true, 'request_ongoing' => true, 'perf' => true),
                "MAX_MEMORY_BY_REQUEST" => 400000000,
                "processLourd" => true,
            ),
            // "SUPER_HEADER"=>array(0=>array("colspan"=>3, "title"=>""), 1=>array("colspan"=>2, "title"=>"year_36"), 2=>array("colspan"=>2, "title"=>"year_37"),
            //                      3=>array("colspan"=>2, "title"=>"year_38"), 4=>array("colspan"=>2, "title"=>"year_39"), 5=>array("colspan"=>2, "title"=>"year_40"), ),

        ),




    );



    public static function loadById($id)
    {
        $obj = new Request();
        //$obj->select_visibilite_horizontale();
        if ($obj->load($id)) {
            return $obj;
        } else return null;
    }


    public static function getRecentClosedTicketsWithSurveyNotReady($period = 99, $nb_req_limit = 1200)
    {
        // $nb_req_limit = 10; // just to test on mobile of rafik
        $date_start = AfwDateHelper::shiftHijriDate("", -$period);
        $obj = new Request();
        $obj->select("status_id", self::$REQUEST_STATUS_CLOSED);
        // $obj->where("(survey_sent is null or survey_sent != 'Y') and (status_date >= '$date_start')");
        $obj->where("(survey_sent is null or survey_sent != 'Y') and (request_date >= '$date_start')");

        return $obj->loadMany($nb_req_limit, "request_date asc");
    }

    public static function getMyCurrentRequests($customer_id, $nb_req_limit = 10)
    {
        $obj = new Request();
        if ((!$customer_id) or ($customer_id < 0)) throw new AfwRuntimeException("getMyCurrentRequests : customer_id [$customer_id] is mandatory field");
        $obj->select("customer_id", $customer_id);
        $old_status_date = AfwDateHelper::shiftHijriDate("", -20);
        $obj->where("status_id not in (" . self::$REQUEST_STATUSES_FINISHED . ") or status_date >= '$old_status_date'");

        return $obj->loadMany($nb_req_limit, "request_date desc");
    }

    public static function getMyFinishedRequests($customer_id, $nb_req_limit = 10)
    {
        $obj = new Request();
        if ((!$customer_id) or ($customer_id < 0)) throw new AfwRuntimeException("getMyCurrentRequests : customer_id [$customer_id] is mandatory field");
        $obj->select("customer_id", $customer_id);
        $old_status_date = AfwDateHelper::shiftHijriDate("", -20);
        $obj->where("status_id in (" . self::$REQUEST_STATUSES_FINISHED . ") or status_date >= '$old_status_date'");

        return $obj->loadMany($nb_req_limit, "request_date desc");
    }

    public static function loadByText($customer_id, $request_date, $request_title, $request_text)
    {
        $obj = new Request();


        $obj->select("customer_id", $customer_id);
        $obj->select("request_date", $request_date);
        $obj->select("request_title", $request_title);
        $obj->select("request_text", $request_text);

        if ($obj->load()) {
            return $obj;
        } else return null;
    }


    public static function loadByCode($request_code)
    {
        $obj = new Request();
        $obj->select("request_code", $request_code);
        $obj->select("active", "Y");
        if ($obj->load()) {
            return $obj;
        } else return null;
    }

    public static function loadByToken($token)
    {
        $obj = new Request();
        $obj->select("survey_token", $token);
        $obj->select("active", "Y");
        if ($obj->load()) {
            return $obj;
        } else return null;
    }


    public static function loadByMainIndex($request_code, $customer_id, $create_obj_if_not_found = false)
    {
        $obj = new Request();


        $obj->select("request_code", $request_code);
        $obj->select("customer_id", $customer_id);

        if ($obj->load()) {
            if ($create_obj_if_not_found) {
                $obj->activate();
            }
            return $obj;
        } elseif ($create_obj_if_not_found) {
            $obj->set("request_code", $request_code);
            $obj->set("customer_id", $customer_id);


            $obj->insert();
            $obj->is_new = true;
            return $obj;
        } else return null;
    }


    public function getRelatedToTicketsCount()
    {
        $req = new Request();
        $req->select("related_request_code", $this->getVal("request_code"));
        $req->select("active", "Y");
        return $req->count();
    }


    public function getRelatedTicket()
    {
        $r_request_code = $this->getVal("related_request_code");
        $customer_id = $this->getVal("customer_id");
        return self::loadByMainIndex($r_request_code, $customer_id, $create_obj_if_not_found = false);
    }

    public function calcClose_date($what = "value") 
    {
        if($this->isFinished()) {
            return $this->getVal("status_date");
        }

        return "";
    }

    public function calcClose_time($what = "value") 
    {
        if($this->isFinished()) {
            return $this->getVal("status_time");
        }

        return "";
    }

    public function calcRelated_request_id($what = "value")
    {
        $rrObj = $this->getRelatedTicket();
        return AfwLoadHelper::giveWhat($rrObj, $what);
    }


    public function getWideDisplay($lang = "ar")
    {

        $data = array();
        $link = array();


        list($data[0], $link[0]) = $this->displayAttribute("customer_id", false, $lang);
        list($data[1], $link[1]) = $this->displayAttribute("request_title", false, $lang);
        if (!$data[1]) $data[1] = "[بدون عنوان-" . $this->getId() . "]";
        list($data[2], $link[2]) = $this->displayAttribute("request_date", false, $lang);
        list($data[3], $link[3]) = $this->displayAttribute("request_time", false, $lang);


        return "[" . $this->getId() . "] - " . implode("-", $data);
    }

    public function getShortDisplay($lang = "ar")
    {
        $data = array();
        $link = array();


        list($data[0], $link[0]) = $this->displayAttribute("request_title", false, $lang);
        if (!$data[0]) $data[0] = "[بدون عنوان-" . $this->getId() . "]";
        $data[1] = $this->showAttribute("request_date"); // $this->decode("status_date", "HIJRI_ONLY");
        if ($this->iamTheSupervisor()) $data[2] = "&star;";
        else $data[2] = ">>>>";

        return implode("-", $data);
    }

    public function getDisplay($lang = "ar")
    {

        $data = array();
        $link = array();


        list($data[0], $link[0]) = $this->displayAttribute("request_title", false, $lang);
        if (!$data[0]) $data[0] = "[بدون عنوان-" . $this->getId() . "]";
        $data[1] = $this->showAttribute("request_date"); // $this->decode("status_date", "HIJRI_ONLY");
        list($data[2], $link[2]) = $this->displayAttribute("request_time", false, $lang);

        return implode("-", $data);
    }



    public function getStatusDisplay($lang = "ar", $context = 'default')
    {

        $data = array();
        $link = array();
        list($status_comment, $link[0]) = $this->displayAttribute("status_comment", false, $lang);
        list($data_status, $link[1]) = $this->displayAttribute("status_id", false, $lang);
        $status_date = $this->showAttribute("status_date");
        if (!$status_date) $status_date = $this->showAttribute("request_date");
        list($status_time, $link[3]) = $this->displayAttribute("status_time", false, $lang);

        return "<span class='crm_status_comment'>$status_comment</span> <span class='crm_status'>$data_status</span> <br><span class='status_date'>$status_date</span>&nbsp;&nbsp;<span class='status_time'>$status_time</span>";
    }


    public static function list_of_request_priority()
    {
        $list_of_items = array();
        $list_of_items[4] = "أولوية منخفضة";  //     code : LOW_PRIO 
        $list_of_items[3] = "أولوية عادية";  //     code : NORMAL_PRIO 
        $list_of_items[2] = "أولوية عالية";  //     code : HIGH_PRIO 
        $list_of_items[1] = "أولوية قصوى";  //     code : URGENT 
        return  $list_of_items;
    }

    /**
     * @param int $doc_type_id
     * @param string $file_code
     * @param AfwStorable $af
     *
     */

    public function uploadedSuccessfully($file_code, $doc_type_id, $af)
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $file_dir_name = dirname(__FILE__);


        $pfObj = RequestFile::loadByMainIndex($this->id, $af->getId(), $create_obj_if_not_found = true);
        $pfObj->set("doc_type_id", $doc_type_id);
        $pfObj->set("response_id", $this->getId());
        $pfObj->set("description", $af->getStoredFileName() . " (" . $pfObj->showAttribute("doc_type_id") . ")");
        $pfObj->update();
    }

    protected function getOtherLinksArray($mode, $genereLog = false, $step = "all")
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $otherLinksArray = $this->getOtherLinksArrayStandard($mode, false, $step);
        $my_id = $this->getId();
        $displ = $this->getDisplay($lang);

        if ($mode == "mode_responseList") {
            // throw new AfwRuntimeException("`$mode` == mode_responseList why here");
            if (!$this->isClosedWithCustomer()) {


                $canRespondOrComment = false;
                // throw new AfwRuntimeException("not isClosedWithCustomer why here");
                if ($this->investigatorCanRespond() or $this->iamTheSupervisor()) {
                    unset($link);
                    $link = array();
                    $title = "تحرير إجابة";
                    $title_detailed = $title . "بخصوص : " . $displ;
                    $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=Response&currmod=crm&sel_request_id=$my_id&sel_response_type_id=1";
                    $link["TITLE"] = $title;
                    $link["PUBLIC"] = true;
                    $link["UGROUPS"] = array();
                    $otherLinksArray[] = $link;
                    $canRespondOrComment = true;
                }

                if ($this->investigatorCanAsk() or $this->iamTheSupervisor()) {
                    unset($link);
                    $link = array();
                    $title = "طلب معلومات من العميل";
                    $title_detailed = $title . "بخصوص : " . $displ;
                    $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=Response&currmod=crm&sel_request_id=$my_id&sel_response_type_id=5";
                    $link["TITLE"] = $title;
                    $link["UGROUPS"] = array();
                    $link["PUBLIC"] = true;
                    $otherLinksArray[] = $link;
                    $canRespondOrComment = true;
                }

                if ($this->investigatorCanComment() or $this->iamTheSupervisor()) {
                    unset($link);
                    $link = array();
                    $title = "إضافة تعليق";
                    $title_detailed = $title . "بخصوص : " . $displ;
                    $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=Response&currmod=crm&sel_request_id=$my_id&sel_response_type_id=2";
                    $link["TITLE"] = $title;
                    $link["UGROUPS"] = array();
                    $link["PUBLIC"] = true;
                    $otherLinksArray[] = $link;
                    $canRespondOrComment = true;
                }

                if (!$canRespondOrComment and (!$this->isStarted())) {
                    unset($link);
                    $link = array();
                    $title = "لم يبدأ العمل على هذا الطلب رجاء الضغط على زر 'بدأ العمل على الطلب' في أسفل صفحة علامة التبويب 2. الخاصة بالردود للتمكن من التعليق أو الاجابة عليه";
                    $link["URL"] = "@help";
                    $link["CODE"] = "stop.and.debugg";
                    $link["TITLE"] = $title;
                    $link["PUBLIC"] = true;
                    $otherLinksArray[] = $link;
                }

                if ($this->investigatorCanShareInfo() or $this->iamTheSupervisor()) {
                    unset($link);
                    $link = array();
                    $title = "تحرير معلومات داخلية (تهم الزملاء لغاية تدريبهم أو مساعدتهم أو غير ذلك)";
                    $title_detailed = $title . "بخصوص : " . $displ;
                    $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=Response&currmod=crm&sel_request_id=$my_id&sel_response_type_id=7";
                    $link["TITLE"] = $title;
                    $link["UGROUPS"] = array();
                    $link["PUBLIC"] = true;
                    $otherLinksArray[] = $link;
                }


                if ($this->isDone() or $this->iamTheSupervisor()) {
                    unset($link);
                    $link = array();
                    $title = "إعادة الطلب إلى المنسق";
                    $title_detailed = $title . "بخصوص : " . $displ;
                    $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=Response&currmod=crm&sel_request_id=$my_id&sel_response_type_id=14";
                    $link["TITLE"] = $title;
                    $link["PUBLIC"] = true;
                    $link["UGROUPS"] = array();
                    $otherLinksArray[] = $link;
                }

                // throw new AfwRuntimeException("debuggggg otherLinksArray = ".var_export($otherLinksArray, true));
            }
        }



        return $otherLinksArray;
    }

    public function beforeDelete($id, $id_replace)
    {
        $objme = AfwSession::getUserConnected();
        if (!$objme->isSuperAdmin()) {
            $this->deleteNotAllowedReason = "Security : Only the plateform administrator can delete this kind of objects";
            return false;
        }
        $server_db_prefix = AfwSession::currentDBPrefix();

        if ($id) {
            if ($id_replace == 0) {
                // FK part of me - not deletable 


                $server_db_prefix = AfwSession::currentDBPrefix(); // FK part of me - deletable 
                // crm.response-الإستفسار 	request_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("delete from ${server_db_prefix}crm.response where request_id = '$id' ");


                // FK not part of me - replaceable 



                // MFK

            } else {
                $server_db_prefix = AfwSession::currentDBPrefix(); // FK on me 
                // crm.response-الإستفسار 	request_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("update ${server_db_prefix}crm.response set request_id='$id_replace' where request_id='$id' ");


                // MFK


            }
            return true;
        }
    }



    public function getFormuleResult($attribute, $what = 'value')
    {
        global $me, $file_dir_name;



        switch ($attribute) {
            case "is_support":
                if ($this->getVal("request_type_id") == self::$REQUEST_TYPE_SUPPORT) return 1;
                return 0;
                break;

            case "is_suggestion":
                if ($this->getVal("request_type_id") == self::$REQUEST_TYPE_SUGGESTION) return 1;
                return 0;
                break;


            case "is_request":
                if ($this->getVal("request_type_id") == self::$REQUEST_TYPE_REQUEST) return 1;
                return 0;
                break;

            case "is_enquiry":
                if ($this->getVal("request_type_id") == self::$REQUEST_TYPE_ENQUIRY) return 1;
                return 0;
                break;

            case "is_complaint":
                if ($this->getVal("request_type_id") == self::$REQUEST_TYPE_COMPLAINT) return 1;
                return 0;
                break;

            case "is_grievance":
                if ($this->getVal("request_type_id") == self::$REQUEST_TYPE_GRIEVANCE) return 1;
                return 0;
                break;

            case "is_balagh":
                if ($this->getVal("request_type_id") == self::$REQUEST_TYPE_BALAGH) return 1;
                return 0;
                break;

            case "is_HI":
                if ($this->getVal("request_type_id") == self::$REQUEST_TYPE_HI) return 1;
                return 0;
                break;

            case "is_satisfied":
                if ($this->getVal("service_satisfied") == "Y") return 1;
                return 0;
                break;

            case "is_indifferent":
                if (($this->getVal("service_satisfied") != "Y") and ($this->getVal("service_satisfied") != "N")) return 1;
                return 0;
                break;

            case "is_not_satisfied":
                if ($this->getVal("service_satisfied") == "N") return 1;
                return 0;
                break;
        }

        return AfwFormulaHelper::calculateFormulaResult($this, $attribute, $what);
    }

    protected function initObject()
    {

        if (!$this->getVal("status_id")) {
            $this->setSlient("status_id", self::$REQUEST_STATUS_DRAFT);
            $this->setSlient("request_date", AfwDateHelper::currentHijriDate());
            $this->setSlient("request_time", date("H:i:s"));
            $this->setSlient("status_date", AfwDateHelper::currentHijriDate());
            $this->setSlient("status_time", date("H:i:s"));
            $this->setSlient("status_comment", "طلب جديد في طور الاعتماد");
        }

        if (!$this->getVal("customer_id")) {
            $theCustomer = AfwSession::getCustomerConnected($throwError = false);
            if ($theCustomer) $this->setSlient("customer_id", $theCustomer->id);
        }

        if (!$this->getVal("customer_type_id")) {
            $customerObjme = $this->hetCustomer();
            if ($customerObjme) $this->setSlient("customer_type_id", $customerObjme->getVal("customer_type_id"));
        }

        if (!$this->getVal("request_code")) {
            $request_code = substr(md5(date("Ymdhis") . $this->getVal("customer_type_id")), 1, self::$REQUEST_CODE_LENGTH);
            $this->setSlient("request_code", $request_code);

            // @todo : check if this code is used by me in previous request 
            // probability = 0.000001 but .....

        }

        $this->setSlient("orgunit_id", self::$CRM_CENTER_ID);







        return true;
    }

    public function afterLoad()
    {
        if (!$this->getVal("status_date")) {
            // throw new AfwRuntimeException("afterLoad : request_date will be setted to [AfwDateHelper::currentHijriDate()]");
            $this->setSlient("status_date", AfwDateHelper::currentHijriDate());
            $this->setSlient("status_time", date("H:i:s"));
        }
        //else throw new AfwRuntimeException("afterLoad : request_date already setted to [".$this->getVal("request_date")."]");   
        return true;
    }


    public function getMyCLStep()
    {
        return "wizardv1_li";   // return "wizard1";
    }


    public function getWizardStepsClass()
    {
        return "steps_wizardv1 clearfix";   // return "hzmSteps";
    }

    public function getStepLiContentHtml($step_num, $step_name)
    {
        return "<span class=\"number\">${step_num}.</span> ${step_name}";
    }

    public function getWizardClass()
    {
        return "wizardv1";
    }

    public function getFieldGroupInfos($fgroup)
    {
        if ($fgroup == "other_data") return array("name" => $fgroup, "css" => "pct_50");
        if ($fgroup == "tech_data") return array("name" => $fgroup, "css" => "pct_100");

        if ($fgroup == "assignment") return array("name" => $fgroup, "css" => "pct_100");
        if ($fgroup == "status") return array("name" => $fgroup, "css" => "pct_100");

        if ($fgroup == "body") return array("name" => $fgroup, "css" => "pct_100");
        if ($fgroup == "props") return array("name" => $fgroup, "css" => "pct_100");

        if ($fgroup == "responseList") return array("name" => $fgroup, "css" => "pct_100");
        if ($fgroup == "request_text") return array("name" => $fgroup, "css" => "pct_100");


        return array("name" => $fgroup, "css" => "none");
    }

    public function canResetAsNew()
    {
        return ($this->iamTheCustomer() and (!$this->isDraft()) and (!$this->isStarted()));
    }


    public function surveyHasBeenSent()
    {
        if ($this->sureIs("survey_sent") or $this->sureIs("survey_opened")) return $this->loadMyToken();
        return false;
    }

    public function customerHasSurveyed()
    {
        /**
         * @var SurveyToken $surveySent
         */
        $surveySent = $this->surveyHasBeenSent();
        if (!$surveySent) return false;
        return $this->sureIs("survey_opened") and $surveySent->sureIs("attribute_yn_1");
    }

    public function customerCanSurvey()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        if (($status_reel_id == self::$REQUEST_STATUS_CLOSED) and ($this->surveyHasBeenSent())
            or $this->calcRequest_very_late()
        )
            return true;

        return false;
    }

    public function customerCanClose()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        if ($status_reel_id == self::$REQUEST_STATUS_DONE) return true;

        return false;
    }

    public function customerCanComment()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        if ($status_reel_id == self::$REQUEST_STATUS_DONE) return true;
        //if($status_reel_id == self::$REQUEST_STATUS_CANCELED) return true;
        if ($status_reel_id == self::$REQUEST_STATUS_REJECTED) return true;

        return false;
    }

    public function isSent()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        return ($status_reel_id >= self::$REQUEST_STATUS_SENT);
    }

    public function isCanceled()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        return ($status_reel_id == self::$REQUEST_STATUS_CANCELED);
    }

    public function isStarted()
    {
        $currStatus = intval($this->getVal("status_id"));

        // MISSED_INFO -  
        if (self::$REQUEST_STATUS_MISSED_INFO == $currStatus) return "عودة للعميل لاستكمال البيانات";

        // MISSED_FILES -  
        if (self::$REQUEST_STATUS_MISSED_FILES == $currStatus) return "عودة للعميل لاستكمال المرفقات";

        // REDIRECT - طلب إعادة التحويل  
        if (self::$REQUEST_STATUS_REDIRECT == $currStatus) return "طلب إعادة التحويل";

        // ONGOING - طلب تحت الإنجاز  
        if (self::$REQUEST_STATUS_ONGOING == $currStatus) return "طلب تحت الإنجاز ";

        // DONE - تمت الإجابة  
        if (self::$REQUEST_STATUS_DONE == $currStatus) return "تمت الإجابة";

        // تدقيق الإجابة - RESPONSE_UNDER_REVISION
        if (self::$REQUEST_STATUS_RESPONSE_UNDER_REVISION == $currStatus) return "تدقيق الإجابة";

        // CLOSED - طلب مغلق  
        if (self::$REQUEST_STATUS_CLOSED == $currStatus) return "طلب مغلق";

        // REJECTED - طلب مستبعد  
        if (self::$REQUEST_STATUS_REJECTED == $currStatus) return "طلب مستبعد";

        return false;
    }


    /*            
    public function timingStatsExists()
    {
        // hours_investigator_work عدد ساعات عمل المنسق';
        // days_investigator عدد أيام عمل المنسق';
        // days_retard عدد أيام التأخير على التذكرة';

        return ($this->getVal("hours_investigator_work") > 0);
    }*/


    public function attributeIsApplicable($attribute)
    {
        $objme = AfwSession::getUserConnected();

        $request_employee_id = $this->getVal("employee_id");
        $connected_employee_id = ($objme) ? $objme->getEmployeeId() : 0;


        /*if ($attribute == "ul_cl_files") {
            return ($this->calc("ul_cl_files") != "");
        }*/


        // hours_investigator_work عدد ساعات عمل المنسق';
        // days_investigator عدد أيام عمل المنسق';
        // days_retard عدد أيام التأخير على التذكرة';
        /* It have no sens that we consider no retard when investigator has not worked yet This encourages the lazy investigators in their laziness.
           لا منطق في اعتبار عدم وجود أي تأخير في حين أن المحقق لم يبدأ عمله بعد؛ فهذا يشجع المحققين المتكاسلين على التمادي في كسلهم.
        if (($attribute == "hours_investigator_work") or
            ($attribute == "days_investigator") or
            ($attribute == "days_retard")
        ) {
            return ($this->timingStatsExists());
        }*/


        if (($attribute == "service_category_id") or
            ($attribute == "service_id") or
            // ($attribute == "request_priority") or (we can change prio before assign where is the pb ??)
            // ($attribute=="orgunit_id") or 
            // ($attribute=="employee_id") or 
            ($attribute == "assign_date") or
            ($attribute == "assign_time")
        ) {
            return ($this->isAssigned());
        }

        if ($attribute == "responseList") {
            return (!in_array($this->getVal("status_id"), [self::$REQUEST_STATUS_DRAFT]));
        }

        if ($attribute == "survey_sent") {
            return $this->isFinished();
        }

        if ($attribute == "survey_opened") {
            return $this->estSent();
        }

        if ($attribute == "request_for") {
            $val = trim($this->getVal($attribute));
            return ($val and ($val != "crm-"));
        }

        if ($attribute == "request_link") {
            $val = trim($this->getVal($attribute));
            return ($val != "");
        }

        if ($attribute == "tip_of_day") {
            $val = trim($this->calc($attribute));
            return (strlen($val) > 5);
        }

        /* rafik 5/9/2026 even if related_request_code is empty investigators and supervisors can fill it
           so keep it applicable
        if ($attribute == "related_request_code") {
            $val = trim($this->getVal($attribute));
            return ($val != "");
        }*/

        if ($attribute == "ref_num") {
            $val = trim($this->getVal($attribute));
            return ($val != "");
        }

        if ($attribute == "survey_token") {
            $val = trim($this->getVal($attribute));
            return ($val != "");
        }

        if ($attribute == "org_name") {
            $val = trim($this->getVal($attribute));
            return ($val != "");
        }





        if (($attribute == "easy_fast") or ($attribute == "service_satisfied") or ($attribute == "pb_resolved") or ($attribute == "general_satisfaction")) {
            return $this->estOpened();
        }

        if (($attribute == "tokenList")) {
            return ($this->customerHasSurveyed());    // count($this->get($attribute))>0
        }



        return parent::attributeIsApplicable($attribute);
    }

    /***************************************************************************************************
     ***************************************************************************************************
     *        
     *
     *                          STATUS MAP - START
     *                          
     *
     ***************************************************************************************************
     ***************************************************************************************************/
    public function  iResponded()
    {
        return false;
    }

    public function  isDone()
    {
        $status_id = intval($this->getVal("status_id"));
        $status_reel_id = self::statusFather($status_id);
        return (($status_reel_id >= self::$REQUEST_STATUS_DONE) or ($status_id == self::$REQUEST_STATUS_RESPONSE_UNDER_REVISION));
    }



    public function  isFinished()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        return ($status_reel_id >= self::$REQUEST_STATUS_CANCELED);
    }


    public function  investigatorCanRespond()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        if ($status_reel_id == self::$REQUEST_STATUS_ONGOING) return true;
        return false;
    }

    public function  investigatorCanAsk()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        if ($status_reel_id == self::$REQUEST_STATUS_ONGOING) return true;
        return false;
    }

    public function  investigatorCanComment()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        if ($status_reel_id == self::$REQUEST_STATUS_ONGOING) return true;
        if ($status_reel_id == self::$REQUEST_STATUS_REDIRECT) return true;
        return false;
    }

    public function  investigatorCanShareInfo()
    {
        return true;
    }








    public function isClosedWithCustomer()
    {
        return $this->isFinished();
    }


    public function isClosed()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        return ($status_reel_id == self::$REQUEST_STATUS_CLOSED);
    }




    public function isExecuted()
    {
        $orgunit_id = $this->getVal("orgunit_id");
        $status_id = $this->getVal("status_id");

        $status_ongoing_arr = [];
        if ($orgunit_id == self::$CRM_CENTER_ID) {
            $status_ongoing_arr = explode(",", self::$REQUEST_STATUSES_ONGOING_SUPERVISOR);
        } else {
            $status_ongoing_arr = explode(",", self::$REQUEST_STATUSES_ONGOING_INVESTIGATOR);
        }

        return (!in_array($status_id, $status_ongoing_arr));
    }

    public function isOngoing()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        return ($status_reel_id >= self::$REQUEST_STATUS_REDIRECT);
    }

    public function isAssigned()
    {
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        return (($status_reel_id >= self::$REQUEST_STATUS_SENT) and ($this->getVal("employee_id") > 0));
    }



    public function  iamTheCustomer()
    {
        $theCustomer = AfwSession::getCustomerConnected();

        if (!$theCustomer) return false;
        if ($theCustomer->id != $this->getVal("customer_id")) return false;

        return true;


        // obsolete (old method of considering customer user in session)
        // $objme = AfwSession::getUserConnected();
        // return ($objme and (($objme->getCustomerId()==$this->getVal("customer_id")) or ($objme->isSuperAdmin())));
    }

    public function  iamTheApprovedInvestigator()
    {
        $objme = AfwSession::getUserConnected();
        if (!$objme) return false;
        if ($objme->isSuperAdmin()) return true;
        $objme_employee_id = $objme->getEmployeeId();
        $is_approved_crm_empl = false;
        $orgunit_id = $this->getVal("orgunit_id");
        if (($objme_employee_id > 0) and ($objme_employee_id == $this->getVal("employee_id")) and ($orgunit_id > 0)) {

            $objCrmEmpl = CrmEmployee::loadByMainIndex($orgunit_id, $objme_employee_id);
            if ($objCrmEmpl) {
                $is_approved_crm_empl = (($objCrmEmpl->getVal("super_admin") == "Y") or ($objCrmEmpl->getVal("admin") == "Y") or ($objCrmEmpl->getVal("approved") == "Y"));
            }
        }


        return $is_approved_crm_empl;
    }



    public function  iamTheApprovedInvestigatorOrNeverRedirectedThisRequest()
    {
        return ($this->iamTheApprovedInvestigator() or $this->theInvestigatorNeverRedirectedThisRequest());
    }

    public function  theInvestigatorNeverRedirectedThisRequest()
    {
        $employee_id = $this->getVal("employee_id");
        $request_id = $this->id;

        $server_db_prefix = AfwSession::currentDBPrefix();
        $nb = AfwDatabase::db_recup_value("select count(*) from $server_db_prefix" . "crm.response where request_id=$request_id and employee_id=$employee_id and active = 'Y' and new_status_id = " . self::$REQUEST_STATUS_REDIRECT);
        return ($nb == 0);
    }

    public function  iamTheInvestigator()
    {
        $objme = AfwSession::getUserConnected();
        if (!$objme) return false;
        $objme_employee_id = $objme->getEmployeeId();
        return (($objme_employee_id > 0) and
            ($objme_employee_id != $this->getVal("supervisor_id")) and
            (($objme_employee_id == $this->getVal("employee_id")) or ($objme->isSuperAdmin()))
        );
    }

    public function  iamTheSupervisor()
    {
        $objme = AfwSession::getUserConnected();
        if (!$objme) return false;
        $objme_employee_id = $objme->getEmployeeId();
        return (($objme_employee_id > 0) and
            (
                ($objme_employee_id == $this->getVal("supervisor_id"))
                // or (($this->getVal("supervisor_id")==0) and (CrmEmployee::isAdmin($objme->id)))
                or ($objme->isSuperAdmin())

            )
        );
    }


    public function iamLastResponderOrSuperAdmin()
    {
        $objme = AfwSession::getUserConnected();
        if (!$objme) return false;
        if ($objme->isSuperAdmin()) return true;

        $respObj = $this->getLastResponse();

        if (!$respObj) return false;

        // $objme_employee_id = $objme->getEmployeeId();

        return ($respObj->getVal("created_by") == $objme->id);
    }


    private function retrieveLastResponse($only_real_response = false)
    {
        $resp = new Response();
        $resp->select("request_id", $this->id);
        $resp->select("active", "Y");
        if ($only_real_response) $resp->where("employee_id not in (0,2)"); // employee is defined and it is not one of the scheduled jobs
        $respActList = $resp->loadMany(1, "response_date desc, response_time desc");

        foreach ($respActList as $respActItem) {
            return $respActItem;
        }

        return null;
    }

    public function getLastResponse($only_real_response = false)
    {
        if (!$this->theLastResponse) {
            $this->theLastResponse = $this->retrieveLastResponse($only_real_response);
        }

        return $this->theLastResponse;
    }




    public function removeLastResponse($lang = "ar")
    {
        // @todo what to do if a notification by email or SMS is sent about this response
        //       i suggest to send to customer another SMS saying please ignore the last SMS sent to you
        //       or block this remove to happen
        //       or make the SMS sent after 2 hours and not immedialtely to give to employee chance to roll-back  
        if (!$this->iamLastResponderOrSuperAdmin()) return array("هذا الرد لم يأت من قبل لهذا الموظف", "");
        $respObj = $this->getLastResponse();

        if ($respObj) {
            $respObj->hide();
            $this->updateRequestAsPerLastResponse($lang, false);
            $this->set("status_action_enum", self::status_action_by_code("removeLastResponse"));
            $this->commit();

            return array("", "تم حذف بيانات الرد الأخير من قبلكم");
        } else {
            array("لم يعد يوجد ردود على هذا الطلب", "");
        }
    }

    public function updateRequestAsPerLastResponse($lang = "ar", $commit = true)
    {
        $respObj = $this->getLastResponse();
        $info = "لا يوجد تغييرات";
        $error = "";
        if ($respObj) {
            $status_id = $respObj->getVal("new_status_id");
            $status_comment = "-- FROM LASTRESPONSE --";
            $info = "تم";
        } else {
            $status_id = 0;
            $status_comment = "-- NO-LAST-RESPONSE-SO-TAKE-DEFAULT --";
            $error = "لا يوجد ردود على هذا الطلب";
        }

        if (!$status_id) {
            $status_id = self::$REQUEST_STATUS_SENT;
            if ($status_comment == "-- FROM LASTRESPONSE --") $status_comment = "-- NO-LAST-RESPONSE-NEW-STATUS-SO-TAKE-DEFAULT --";
        }

        if ($this->getVal("status_id") != $status_id) {
            $oldWho = $this->whoIsInCharge($this->getVal("status_id"));
            $newWho = $this->whoIsInCharge($status_id);
            if ($oldWho != $newWho) {
                $this->set("assign_date", AfwDateHelper::currentHijriDate());
                $this->set("assign_time", date("H:i:s"));
            }
            $this->set("status_id", $status_id);
            $this->set("status_date", AfwDateHelper::currentHijriDate());
            $this->set("status_time", date("H:i:s"));
            $this->set("status_comment", $status_comment);
            list($error, $info) = $this->updateMyDOL($lang, $commit);
            if (!$error) {
                list($error, $info2) = $this->restoreResponsibleIfLost($lang);
            }
        } else {
            $info = "لا يوجد تغييرات";
            $error = "";
        }

        return [$error, $info];
    }




    public function getLastResponseCanBeApproved()
    {
        $resp = new Response();
        $resp->select("request_id", $this->id);
        $resp->select("active", "Y");
        $resp->where("response_type_id in (" . ResponseType::$RESPONSE_TYPES_ARE_TO_APPROVE . ")");
        $respActList = $resp->loadMany(1, "response_date desc, response_time desc");

        $lact = array();

        foreach ($respActList as $respActItem) {
            return $respActItem;
        }
        return null;
    }


    public function getCrmAIRecommendation($lang = "ar")
    {
        if ($this->calcRequest_very_late() > 0) {
            $message_prefix = $this->tm("There has been a significant delay in responding to this request; please be advised that the request is currently with", $lang);
            $message_suffix = $this->tm("and is being investigated by", $lang);
            $dep_name = $this->decode("orgunit_id", '', false, $lang);
            $empl_name = $this->decode("employee_id", '', false, $lang);

            if ($dep_name and $empl_name) {
                $message = $message_prefix . " " . $dep_name . " " . $message_suffix . " " . $empl_name;
                return [$message, "protest"];
            }
        }

        return ["", ""];
    }

    public function getLastActionOnRequest($lang = "ar")
    {
        $resp = new Response();
        $resp->select("request_id", $this->id);
        $resp->select("active", "Y");
        $resp->where("(response_type_id in (" . ResponseType::$RESPONSE_TYPES_ARE_PURE_ACTIONS . ") or internal = 'N')");
        $resp->where("(new_status_id not in (" . self::$REQUEST_STATUSES_INTERNAL . "))");
        $respActList = $resp->loadMany(1, "response_date desc, response_time desc");

        $lact = array();

        $respActItemId = null;
        foreach ($respActList as $respActItem) {
            /**
             * @var Response $respActItem
             */
            $lact[] = $respActItem->getActionTitle($lang);
            $respActItemId = $respActItem->id;
        }

        return [implode("<br>\n", $lact), $respActItemId];
    }


    public function getFinalDecisionOnRequest($lang = "ar")
    {
        $resp = new Response();
        $resp->select("request_id", $this->id);
        $resp->select("active", "Y");
        $resp->where("response_type_id in (1,5) and internal = 'N'"); // definition of final decision
        $respActList = $resp->loadMany(1, "response_date desc, response_time desc");

        $lact = array();

        foreach ($respActList as $respActItem) {
            $lact[] = $respActItem->getVal("response_text");
        }

        return implode("<br>\n", $lact);
    }



    public function getLastInstructionOnRequest($lang = "ar", $separator = "<br>\n", $limit = 1)
    {
        $resp = new Response();
        $resp->select("request_id", $this->id);
        $resp->select("active", "Y");
        $resp->where("response_type_id not in (3,6) and internal = 'N'"); // definition of last instruction
        $respActList = $resp->loadMany($limit, "response_date desc, response_time desc");

        $lact = array();

        foreach ($respActList as $respActItem) {
            $lact[] = $respActItem->getVal("response_text");
        }

        return implode($separator, $lact);
    }

    public function getLastInstructionDetailsOnRequest($lang = "ar")
    {
        $inst = self::getLastInstructionOnRequest($lang, "\n");
        $inst_arr = explode("\n", $inst);

        $file_titles_arr = array();

        $files_started = false;

        foreach ($inst_arr as $key => $inst_line) {
            if ($files_started) {
                $inst_line = trim($inst_line);
                if ($inst_line) {
                    $file_titles_arr[] = $inst_line;
                }
                unset($inst_arr[$key]);
            }

            if (AfwStringHelper::stringStartsWith($inst_line, "----")) {
                unset($inst_arr[$key]);
                $files_started = true;
            }
        }

        if ($this->hasMissedFiles() and (count($file_titles_arr) == 0)) {
            $file_titles_arr[] = "المرفق المطلوب";
        }

        return array(implode("\n", $inst_arr), $file_titles_arr);
    }


    public function addCustomerComment($comment, $lang)
    {
        // keep same status
        $new_status_id = $this->getVal("status_id");

        $this->theLastResponse = Response::createNewResponse(
            $this->getId(),
            AfwDateHelper::currentHijriDate(),
            date("H:i:s"),
            0,
            0,
            $new_status_id,
            ResponseType::$RESPONSE_TYPE_COMMENT,
            $comment,
            $response_link = "",
            $internal = "N",
            $module_id = 0
        );




        AfwSession::pushSuccess($this->tm("Thanks, Your comment is saved.", $lang));
    }

    public function sendSmsToCustomer($template, $lang, $token_arr)
    {

        $customer_id = $this->getVal("customer_id");
        $the_customer = $this->hetCustomer();
        /**
         * @var CrmCustomer $the_customer
         */
        if ($the_customer) {
            $actionParamsArr = [];
            $actionParamsArr[0] = $template;
            return $the_customer->smsRetrieveAction($lang, $actionParamsArr, $only_get_description = false, $token_arr);
        }

        return [false, "No customer id=$customer_id found for this request", "", $template];
    }

    public function customerChangeStatus($new_status_id, $status_comment, $status_action_enum)
    {
        return $this->changeStatus("customer", $new_status_id, $status_comment, $status_action_enum, "N", false, 0, null, null, true);
    }


    public function repareResponseDate($lang='ar') {
        $request_id = $this->id;
        $server_db_prefix = AfwSession::currentDBPrefix();
        $row = AfwDatabase::db_recup_row("select response_date, response_time from " . $server_db_prefix . "crm.response where request_id = $request_id and active='Y' and new_status_id = 5 order by response_date desc, response_time desc limit 1");
        if($row and $row["response_date"]) {
            $response_date = $row["response_date"];
            $response_time = $row["response_time"];
            if(!$response_time) $response_time = "11:00:00"; // middle of work period وسط الدوام وبالله التوفيق
            $this->set("response_date", $response_date);
            $this->set("response_time", $response_time);
            $this->updateHoursInvestigatorWork($lang, true, true);
            
            return ["", "repare date to ($response_date/$response_time)", "", 1];
        }

        return ["", "", "No response found, nothing done", 0];
    }

    /**
     * @param string $caller "customer" or "investigator" or "supervisor" or "job" or "system"
     * @param int $new_status_id
     * @param string $status_comment
     * @param int $status_action_enum
     * @param string $internal "Y" or "N"
     * @param bool $silent if true no response will be created and no status_changed process will be triggered, just the request status will be updated (used when we need to update status without triggering any action like when we remove last response)
     * @param int $question_id if this status change is related to a question answer we can pass here the question id to be able to link this status change to the question answer in the response comment for example, this will be useful when we will need to remove this status change later by removing the response related to this question answer and then we can know from the response comment which status change we need to roll-back to which status
     * @param Orgunit|null $objOrgunit if the status change is related to an orgunit action we can pass here the orgunit object to be able to link this status change to the orgunit in the response comment for example, this will be useful when we will need to remove this status change later by removing the response related to this orgunit action and then we can know from the response comment which status change we need to roll-back to which status
     * @param Employee|null $objEmployee if the status change is related to an employee action
     */
    public function changeStatus($caller, $new_status_id, $status_comment, $status_action_enum, $internal = "N", $silent = false, $question_id = 0, $objOrgunit = null, $objEmployee = null, $fromCustomer = false, $fromJob = false)
    {
        // $lang = AfwLanguageHelper::getGlobalLanguage();
        UfwWorkContext::setSubContext($caller);
        $silent_force = false;
        $errors = "";
        $warnings = "";
        $infos = "";
        $technicals = "";
        /**
         * @var Employee $objEmployee
         */
        $objEmployee = null;
        $objOrgunit = null;
        $resoObj = null;

        if ($fromCustomer) {
            $objEmployee = Employee::getCustomerEmployee();
        } elseif ($fromJob) {
            $objEmployeeUser = AfwSession::getUserConnected();
            if ($objEmployeeUser) $objEmployee = $objEmployeeUser->getEmployee();
            if (!$objEmployee) $objEmployee = Employee::getStandardJobEmployee();
        } else {
            $objEmployeeUser = AfwSession::getUserConnected();
            if ($objEmployeeUser) {
                $objEmployee = $objEmployeeUser->getEmployee();
            }

            if ($objEmployee) {
                $objOrgunit = $objEmployee->het("id_sh_dep");
            }
        }


        /*if($objEmployee) $objEmployeeUser = $objEmployee->het("auser_id");
        
        if(!$objEmployeeUser) 
        {
            $objEmployeeUser = AfwSession::getUserConnected();
            $orgunit_id = ($objEmployeeUser) ? $objEmployeeUser->getMyDepartmentId() : 0;
        }*/


        $employee_id = ($objEmployee) ? $objEmployee->id : 0;
        $orgunit_id = ($objOrgunit) ? $objOrgunit->id : 0;


        $old_status = $this->getVal("status_id");
        if (($new_status_id == Request::$REQUEST_STATUS_DRAFT) and (!$old_status)) $silent_force = true;

        if ($new_status_id != $old_status) {
            $lang = AfwLanguageHelper::getGlobalLanguage();
            list($errors, $infos) = $this->restoreResponsibleIfLost($lang);
            if ($errors) AfwSession::pushError($errors);

            if ($this->requestIsToComplete() and ($new_status_id == Request::$REQUEST_STATUS_ONGOING)) {
                $response_type = ResponseType::$RESPONSE_TYPE_COMPLETE;
            } else {
                $response_type = ResponseType::$RESPONSE_TYPE_STATUS_CHANGE;
            }

            if ((!$silent) and (!$silent_force) and (!$fromCustomer)) {
                // AfwSession::pushInformation("rafik-debugg : creating new response"); 
                $resoObj = Response::createNewResponse(
                    $this->getId(),
                    AfwDateHelper::currentHijriDate(),
                    date("H:i:s"),
                    $orgunit_id,
                    $employee_id,
                    $new_status_id,
                    $response_type,
                    $status_comment, // ." <!-- QID$question_id -->",
                    $response_link = "",
                    $internal,
                    $module_id = 0
                );
                $technicals .= "<br> > response created $status_comment new_status_id=$new_status_id";
                // AfwSession::pushInformation("rafik-debugg : new response created");                                                     






            }
            // AfwSession::pushInformation("rafik-debugg : updating status of request to $new_status_id"); 

            if ($resoObj) $this->theLastResponse = $resoObj;

            $filesUploaded_action_enum = Request::status_action_by_code("filesUploaded");
            $dataCompleted_action_enum = Request::status_action_by_code("dataCompleted");

            if (($status_action_enum == $filesUploaded_action_enum) or
                ($status_action_enum == $dataCompleted_action_enum)
            ) {
                $this->set("request_priority", 2);
            }

            if ($this->calcRequest_late() or $this->sureIs("is_balagh")) {
                $this->set("request_priority", 1);
            }

            if (($new_status_id == self::$REQUEST_STATUS_DONE) or
                ($new_status_id == self::$REQUEST_STATUS_CANCELED) or
                ($new_status_id == self::$REQUEST_STATUS_CLOSED) or
                ($new_status_id == self::$REQUEST_STATUS_REJECTED) or
                ($new_status_id == self::$REQUEST_STATUS_IGNORED)
            ) {
                $this->updateHoursInvestigatorWork('ar', false);
            }

            $oldWho = $this->whoIsInCharge($this->getVal("status_id"));
            $newWho = $this->whoIsInCharge($new_status_id);
            if ($oldWho != $newWho) {
                $this->set("assign_date", AfwDateHelper::currentHijriDate());
                $this->set("assign_time", date("H:i:s"));
            }

            $this->set("status_id", $new_status_id);
            if ($new_status_id == Request::$REQUEST_STATUS_DRAFT) {
                $this->set("orgunit_id", self::$CRM_CENTER_ID);
            }
            $this->set("status_action_enum", $status_action_enum);
            if ($new_status_id == self::$REQUEST_STATUS_SENT) {
                $this->set("request_date", AfwDateHelper::currentHijriDate());
                $this->set("request_time", date("H:i:s"));
            }
            $this->set("status_date", AfwDateHelper::currentHijriDate());
            $this->set("status_time", date("H:i:s"));
            if ($new_status_id == self::$REQUEST_STATUS_DONE) {
                $this->set("response_date", AfwDateHelper::currentHijriDate());
                $this->set("status_time", date("H:i:s"));
            }
            $this->set("status_comment", $status_comment);
            $this->updateMyDOL("ar", false);
            $new_status_decoded = $this->decode("status_id");
            if ($this->commit()) {
                $technicals .= "<br> > request-status changed to $new_status_id/$new_status_decoded <br> > with comments $status_comment";
                $technicals .= $this->statusChanged($old_status, $resoObj->id, $fromCustomer, $fromJob, $new_status_id);
            } else {
                $errors = "فشلت عملية تحديث حالة الطلب يرجى المحاولة لاحقا";
                AfwSession::pushError($errors);

                $technicals .= "<br> > failed changing request-status to $new_status_id/$new_status_decoded / $status_comment";
            }
            /*
                    $rand = rand(1011,9000);
                    
                    if(!$once) 
                    {
                        throw new AfwRuntimeException("change Status entered first time");
                        $once = 1;
                    }
                    else throw new AfwRuntimeException("change Status entered second time");
                    */

            // ." ($rand)"


        }

        $customer_id = $this->getVal("customer_id");

        if ($customer_id == 11772 and (($employee_id == 1) or (!$employee_id))) // testing rafik customer
        {
            AfwSession::pushWarning("debugging...with...rafik : " . $technicals);
        }


        // AfwSession::pushInformation("rafik-debugg : status of request updated to $new_status_id with comment : $status_comment"); 

        /*
                if($new_status_id != $this->getVal("status_id"))
                {
                    if($new_status_id == self::$REQUEST_STATUS_CLOSED)
                    {
                        $resoObj->other_infos["survey_url"] = CrmCustomerSurvey::survey ClosedTicket($this);                        
                    }
                }
                */

        return array($resoObj, $errors, $warnings, $infos, $technicals);
    }

    public function mySurveyUrl()
    {
        $token = $this->getVal("survey_token");

        if ($token) // means that survey record and url are ready
        {
            $crm_survey_plateform = AfwSession::config('crm_survey_plateform', 'crm_survey');
            if ($crm_survey_plateform == "limesurvey") {
                $crm_survey_id = AfwSession::config('crm_survey_id', '174363');
                $lime_survey_domain = AfwSession::config('lime_survey_domain', '');
                if ($lime_survey_domain and $crm_survey_id) {
                    $limesurvey_url = AfwSession::config('limesurvey_url', "http://$lime_survey_domain/surv/i.php");
                    return "$limesurvey_url/$crm_survey_id?token=$token";
                }
            } else {
                return SurveyToken::getTokenUrl($token);
            }
        }
        return "##";
    }

    public function getPlateformEvalToken()
    {
        $mpid_value = 987 + $this->id;
        $token = substr(md5("mp" . $mpid_value . "rd" . $this->getVal("request_date")), 0, 11);
        return "s2" . $token . "2s";
    }

    public function resetSurveyForMe($lang = "ar")
    {
        $token = $this->getVal("survey_token");
        if (!$token) {
            $mpid_value = 100000 + $this->id;
            $token = CrmCustomerSurvey::proposeToken($mpid_value, $length = 15);
        }
        $this->createTokenForMe($token, $forceUpdateData = true);

        return ['', 'survey data has been reset : tkn = ' . $token];
    }



    public function createTokenForMe($token, $forceUpdateData = false)
    {

        $objToken = SurveyToken::loadByToken($token, true);
        if ($objToken->is_new or $forceUpdateData) {
            $ticket_orgunit = $this->showAttribute("orgunit_id");
            // @todo bring language of customer
            $language_value = "ar";
            $final_decision = $this->getFinalDecisionOnRequest($language_value);

            $objToken->set("survey_id", 1);
            $objToken->set("customer_id", $this->getVal("customer_id"));

            if (!$objToken->sureIs("attribute_yn_1")) // if already responsed do not reset responses
            {
                $objToken->set("attribute_yn_1", 'N');
                $objToken->set("attribute_enum_1", 0);
                $objToken->set("attribute_enum_2", 0);
                $objToken->set("attribute_enum_3", 0);
                $objToken->set("attribute_enum_4", 0);
                $objToken->set("attribute_area_1", "");
            }

            $request_date_val = $this->getVal("request_date");
            $request_gdate_val = AfwDateHelper::hijriToGreg($request_date_val);

            $objToken->set("attribute_date_1", $request_date_val);
            $objToken->set("attribute_gdate_1", $request_gdate_val);
            // above field added and update like this :
            // ALTER TABLE xxx_crm.survey_token add   attribute_date_1 varchar(8) DEFAULT NULL  AFTER attribute_yn_10;
            // update xxx_crm.survey_token s set s.attribute_date_1=(select request_date from xxx_crm.request r where r.survey_token = s.survey_token);
            $objToken->set("attribute_string_1", $this->getVal("request_code"));
            $objToken->set("attribute_string_2", $this->getVal("request_title"));
            $objToken->set("attribute_string_3", $ticket_orgunit);
            $objToken->set("attribute_area_2", $final_decision);
            $objToken->set("attribute_area_3", $this->getVal("request_text"));
            $objToken->commit();
        }

        $this->set("survey_token", $token);
        $this->set("survey_sent", "W");
        $this->commit();

        return $objToken;
    }

    public function createSurvey2TokenForMe($forceUpdateData = false)
    {
        $token2 = $this->getPlateformEvalToken();
        $objToken = SurveyToken::loadByToken($token2, true);
        if ($objToken->is_new or $forceUpdateData) {
            $objToken->set("survey_id", 2);
            $objToken->set("customer_id", $this->getVal("customer_id"));
            $objToken->set("attribute_enum_1", 0);
            $request_date_val = $this->getVal("request_date");
            $request_gdate_val = AfwDateHelper::hijriToGreg($request_date_val);

            $objToken->set("attribute_date_1", $request_date_val);
            $objToken->set("attribute_gdate_1", $request_gdate_val);
            $objToken->set("attribute_string_1", $this->getVal("request_code"));
            $objToken->commit();
        }

        return [$token2, $objToken];
    }

    public function mySurvey2Url()
    {
        list($token2,) = $this->createSurvey2TokenForMe();
        return SurveyToken::getTokenUrl($token2);
    }

    public function isOldRequest()
    {
        $request_date_limit = AfwDateHelper::shiftHijriDate("", -17);
        return ($this->getVal("request_date") < $request_date_limit) ? "RD" . $this->getVal("request_date") . "-less-than-" . $request_date_limit : "";
    }

    public function intro2ToHide()
    {
        // @todo bring language of customer
        /*
        $language_value = "ar";
        $final_decision = $this->getFinalDecisionOnRequest($language_value);
        if(strlen($final_decision)>256) return true;
        */


        // now always hide because he can click to quick show

        return true;
    }

    public function loadMyToken()
    {
        $token = $this->getVal("survey_token");
        if ($token) return SurveyToken::loadByToken($token);
        return null;
    }



    public function surveyBySMS($lang = "ar")
    {
        $template = "survey";
        $my_survey_url = $this->mySurveyUrl();
        if ($my_survey_url) {
            // send SMS to warn customer
            $token_arr = array(
                "[title]" => $this->getVal("request_title"),
                // "first_name_ar" => $customerObj->getVal("first_name_ar"),
                "[survey_url]" => $my_survey_url,
                "[type]" => $this->showAttribute("request_type_id", null, true, $lang),
                "[code]" => $this->getVal("request_code"),
            );
            return $this->sendSmsToCustomer($template, $lang, $token_arr);
        } else return [false, "no survey token generated", "", $template];
    }

    /**
     * @param int $status_id
     */
    public static function isDoneStatus($status_id) {
        return (($status_id == Request::$REQUEST_STATUS_DONE) or ($status_id == Request::$REQUEST_STATUS_CLOSED));
    }



    /**
     * @param int $old_status
     * @param int $new_status_id
     */
    public static function requestIsBootstraped($old_status, $new_status_id) {
        return (($new_status_id != $old_status) and
            (($new_status_id == Request::$REQUEST_STATUS_MISSED_FILES) or
                ($new_status_id == Request::$REQUEST_STATUS_MISSED_INFO) or
                ((!self::isDoneStatus($old_status)) and self::isDoneStatus($new_status_id))
            ));
    }

    /**
     * @param int $old_status
     * @param int $new_status_id
     */
    public static function requestIsResponded($old_status, $new_status_id) {
        return (($new_status_id != $old_status) and
                ((!self::isDoneStatus($old_status)) and self::isDoneStatus($new_status_id))
               );
    }


    /**
     * @param int $old_status
     * @param int $responseId
     * @param int $new_status_id
     */
    public function statusChanged($old_status, $responseId, $fromCustomer = false, $fromJob = false, $new_status_id = null)
    {
        global $statusChanged;

        $isBalagh = ($this->getVal("request_type_id") == Request::$REQUEST_TYPE_BALAGH);

        $technicals_log = "<br> > responseId=$responseId ";
        if (!$new_status_id) $new_status_id = $this->getVal("status_id");
        $lang = AfwLanguageHelper::getGlobalLanguage();
        if (!$lang) $lang = "ar";
        $objme = AfwSession::getUserConnected();
        $survey_url = null;
        if ($new_status_id == self::$REQUEST_STATUS_CLOSED) {
            // AfwSession::pushInformation("rafik-debugg : creating survey token"); 
            list($error, $sucess) = CrmCustomerSurvey::surveyClosedTicket($this, $lang, false);
            // AfwSession::pushInformation("rafik-debugg : survey token created"); 
        } else {
            $survey_url = null;
        }

        if ($objme) $status_decoded = $this->decode("status_id");
        else $status_decoded = "[" . $this->getCustomerStatus($lang) . "]"; // fromCustomer=$fromCustomer status-$new_status_id=

        $success_message = "";
        if ($new_status_id == Request::$REQUEST_STATUS_CANCELED) $success_message = $this->tm("ticket canceled", $lang);
        elseif (($new_status_id != Request::$REQUEST_STATUS_SENT)    and
            ($new_status_id != Request::$REQUEST_STATUS_ONGOING) and
            ($new_status_id != Request::$REQUEST_STATUS_ASSIGNED)
        ) {
            $success_message = $this->tm("status changed to", $lang) . " \"$status_decoded\"";

            /*if ($fromCustomer and ($new_status_id == Request::$REQUEST_STATUS_MISSED_FILES)) {
                throw new AfwRuntimeException("from customer strange status change old_status=$old_status, responseId=$responseId : $success_message");
            }*/
        } else {
            $success_message = $this->tm("request sent for investigation", $lang);
        }

        if ($survey_url) {
            $success_message .= "<br>رابط الاستبيان : " . $survey_url;
        }

        if ($responseId) {
            $success_message .= "<br>مسلسل الرد : " . $responseId;
        }

        if ($success_message) AfwSession::pushSuccess($success_message);

        if ((!$fromCustomer) and
            ($new_status_id != $old_status) and
            ($new_status_id == Request::$REQUEST_STATUS_CLOSED)
        ) {
            // @todo here check why we enter twice :
            if (!$statusChanged) {
                $statusChanged = 1;
                // debug_print_backtrace();
            } else {
                throw new AfwRuntimeException("NOTICE : SMS Will be sent twice");
            }
            list($done, $reason, $sms_body, $template) = $this->surveyBySMS($lang);


            if ($done) {
                $this->set("survey_sent", "Y");
                $this->commit();
                AfwSession::pushSuccess("تمت دعوة العميل للمشاركة في الاستبيان عبر الرسالة التالية : " . $sms_body);
                $technicals_log .= "<br> > sendSmsToCustomer done with template=$template, lang=$lang, infos=$reason";
            } else {
                AfwSession::pushWarning("فشلت دعوة العميل للمشاركة في الاستبيان <!-- reason=$reason -->");
                $technicals_log .= "<br> > sendSmsToCustomer failed with template=$template, lang=$lang reason=$reason";
            }
        } elseif ((!$fromCustomer) and (!$isBalagh) and self::requestIsBootstraped($old_status, $new_status_id)) {
            $customerObj = $this->hetCustomer();
            // send SMS to warn customer
            $token_arr = array(
                "[title]" => $this->getVal("request_title"),
                "[first_name_ar]" => $customerObj->getVal("first_name_ar"),
                "[crm_site_url]" => AfwSession::config("crm_site_url", "[crm-site]"),
            );
            list($done, $reason, $sms_body) = $this->sendSmsToCustomer($template = "news", $lang, $token_arr);
            if ($done) {
                AfwSession::pushSuccess("تم اعلام العميل بهذا التغيير على التذكرة عبر الرسالة التالية : " . $sms_body);
                $technicals_log .= "<br> > sendSmsToCustomer done with template=$template, lang=$lang, infos=$reason";
            } else {
                AfwSession::pushWarning("فشل اعلام العميل بهذا التغيير على التذكرة <!-- reason=$reason -->");
                $technicals_log .= "<br> > sendSmsToCustomer failed with template=$template, lang=$lang reason=$reason";
            }
        } elseif ((!$fromCustomer) and $isBalagh and self::requestIsResponded($old_status, $new_status_id)) {
            // $customerObj = $this->hetCustomer();
            // send SMS to warn customer
            $token_arr = array(
                "[request_code]" => $this->getVal("request_code"),
                // "[first_name_ar]" => $customerObj->getVal("first_name_ar"),
                // "[crm_site_url]" => AfwSession::config("crm_site_url", "[crm-site]"),
            );
            list($done, $reason, $sms_body) = $this->sendSmsToCustomer($template = "balagh_done", $lang, $token_arr);
            if ($done) {
                AfwSession::pushSuccess("تم اعلام العميل بهذا التغيير على اليلاغ عبر الرسالة التالية : " . $sms_body);
                $technicals_log .= "<br> > sendSmsToCustomer done with template=$template, lang=$lang, infos=$reason";
            } else {
                AfwSession::pushWarning("فشل اعلام العميل بهذا التغيير على اليلاغ <!-- reason=$reason -->");
                $technicals_log .= "<br> > sendSmsToCustomer failed with template=$template, lang=$lang reason=$reason";
            }
        }

        return $technicals_log;
    }

    public function getCustomerStatus($lang = "ar")
    {
        $statusObj = $this->het("status_id");

        if ($lang != "en") $lang = "ar";

        if ($statusObj) {
            return $statusObj->getVal("customer_status_name_$lang");
        }

        return "???";
    }


    public function sendRequest($lang = "ar", $caller = "???", $internal = "N", $objOrgunit = null, $objEmployee = null)
    {
        $old_status = $this->getVal("status_id");
        $old_supervisor_id = $this->getVal("supervisor_id");
        // send the request 
        $status_comment = "تم إرسال الطلب إلى مشرف خدمة العملاء من أجل توجيهه للجهة المختصة";
        $this->changeStatus("sendRequest-" . $caller, self::$REQUEST_STATUS_SENT, $status_comment, self::status_action_by_code("sendRequest"), $internal, $silent = false, $question_id = 0, $objOrgunit, $objEmployee);


        $development_mode = AfwSession::devMode();



        // select notification type depending on settings 
        $notify_customer_arr = AfwSession::config("notify_customer", null);
        $notify_customer_new_request_settings = $notify_customer_arr["new_request"];

        $notify_supervisor_arr = AfwSession::config("notify_supervisor", null);
        $notify_supervisor_assign_settings = $notify_supervisor_arr["assign_request"];

        $disable_notifications = AfwSession::config("disable_notifications", null);


        // notify the customer 
        $the_customer = $this->hetCustomer();
        if (($old_status < self::$REQUEST_STATUS_SENT) and (!$old_supervisor_id)) {
            if ($the_customer) {
                if (!$disable_notifications) {
                    $receiver = array();
                    $receiver["mobile"] = $the_customer->getVal("mobile");
                    $receiver["email"] = $the_customer->getVal("email");
                    $receiver["id"] = "customeridn-" . $the_customer->getVal("idn");
                    $notification_sender_result_arr = UfwNotificationManager::sendNotification($notify_customer_new_request_settings, $receiver, "new_request", $this, $lang);
                    foreach ($notification_sender_result_arr as $notification_type => $notification_sender_result_item) {
                        $notification_sender_result_ok = $notification_sender_result_item[0];
                        $notification_sender_result_message = $notification_sender_result_item[1];
                        $notification_message = $notification_sender_result_item[2];
                        if ((!$notification_sender_result_ok) and ($development_mode)) {
                            AfwSession::pushError($this->tr($notification_type) . " &larr; " . $notification_message . " &larr; " . $notification_sender_result_message);
                        }
                    }
                } else {
                    AfwSession::pushWarning($this->tm("real customer notification is disabled and will only be simulated"));
                }
            } else AfwSession::pushWarning($this->tm("can't send notification to customer, the request is without customer defined"));
        }

        // assign to supervisor if not already done
        if (!$old_supervisor_id) {
            //$supervisorObj = $this->assignRandomSupervisor($commit=true);
            $supervisorObj = $this->assignBestAvailableSupervisor($lang, $pbm = false);

            // notify the supervisor
            if ($supervisorObj) {
                $status_comment .= " وتم تعيين مشرف على هذا الطلب";
                $receiver = array();
                $receiver["mobile"] = $supervisorObj->getVal("mobile");
                $receiver["email"] = $supervisorObj->getVal("email");
                $receiver["id"] = "supervisor:" . $supervisorObj->getVal("email");
                $notification_sender_result_arr = UfwNotificationManager::sendNotification($notify_supervisor_assign_settings, $receiver, "assign_request", $this, $lang);
                foreach ($notification_sender_result_arr as $notification_type => $notification_sender_result_item) {
                    $notification_sender_result_ok = $notification_sender_result_item[0];
                    $notification_sender_result_message = $notification_sender_result_item[1];
                    $notification_message = $notification_sender_result_item[2];
                    if ((!$notification_sender_result_ok) and ($development_mode)) {
                        AfwSession::pushError($this->tr($notification_type) . " &larr; " . $notification_message . " &larr; " . $notification_sender_result_message);
                    }
                }
            } elseif ($development_mode) AfwSession::pushWarning($this->tm("can't assign a supervisor to the request"));
        }

        return ["", $status_comment];
    }


    public function resetRequestNew($lang = "ar")
    {
        $objme = AfwSession::getUserConnected();
        $employeeObj = $objme ? $objme->getEmployee() : null; // , "N", false, 0, null, $employeeObj
        /*
            if($objme) 
               $status_comment = "تعديل حالة التذكرة بطلب من الموظف ".$objme->getDisplay($lang);
            else*/
        $status_comment = "يمكن للعميل اجراء التعديلات على طلبه الآن";

        $this->changeStatus("resetRequestNew-by-customer", self::$REQUEST_STATUS_DRAFT, $status_comment, self::status_action_by_code("resetRequestNew"), "N", false, 0, null, $employeeObj, ($employeeObj == null));
        return array("", $status_comment);
    }

    public function refreshRequest($lang = "ar")
    {
        // just to reload page and avoid user use F5 keybord button
        return array("", "تم تحديث بيانات الطلب");
    }


    public function unAssignRequest($lang = "ar", $caller = "???")
    {
        return $this->assignRequest(0, $lang, "Y", $caller, "atuar");
    }

    public function assignRequest($employeeId, $lang = "ar", $internal = "Y", $caller = "???", $special_authorization = "")
    {
        // rafik @important : DO NOT REMOVE BELOW
        // if already assigned do nothing and return a message to caller
        // otherwise we will update the assign_date and assign_time and 
        // this will be a problem for reporting and time-work calculation
        if ($this->getVal("employee_id") == $employeeId) {
            return array("الطلب مسند من قبل لهذا الموظف", "");
        }

        // $employeeId is mandatory except if we want to unassign the request, 
        // in this case we should pass 0 as employeeId and string `atuar` Authrorize The UnAssign Request
        // as special_authorization to avoid exception
        if ((!$employeeId) and ($this->getVal("employee_id") > 0) and ($special_authorization != "atuar")) throw new AfwRuntimeException("strange attempt to unassign the request ID=" . $this->id);
        if (!$employeeId) return array("", "failed attempt to unassign a request already not assigned nothing-done");

        $this->set("employee_id", $employeeId);

        $objOrgunit = null;
        $objEmployee = $this->het("employee_id");
        $this->set("assign_date", AfwDateHelper::currentHijriDate());
        $this->set("assign_time", date("H:i:s"));
        $this->commit();
        if ($employeeId > 0) {
            $status_comment = $this->tm("The request was assigned to the employee", $lang) . " : " . $this->showAttribute("employee_id", null, true, $lang);
            // if($employeeId == 1790) AfwRunHelper::unSafeDie("case of employeeId = $employeeId");
            $this->changeStatus("assignRequest-" . $caller, self::$REQUEST_STATUS_ASSIGNED, $status_comment, self::status_action_by_code("assignRequest"), $internal, false, 0, $objOrgunit, $objEmployee);
        } else {
            // should never happen as above we test  if (!$employeeId) return ....
            $status_comment = $this->tm("The request is waiting assignment", $lang);
            $this->changeStatus("un-assignRequest-" . $caller, self::$REQUEST_STATUS_SENT, $status_comment, self::status_action_by_code("unAssignRequest"), $internal, false, 0, $objOrgunit, $objEmployee);
        }
        // AfwRunHelper::safeDie($status_comment, "employee_id = ". $employeeId);
        return array("", $status_comment);
    }

    public function redirectRequest($lang = "ar")
    {
        // die("rafik-debugg : start of redirectRequest");
        $status_comment = "تمت ملاحظة أن هذا الطلب ليس من تخصص هذه الإدارة واخطار مركز خدمة العملاء من أجل إعادة التحويل";
        $this->changeStatus("redirectRequest btn", self::$REQUEST_STATUS_REDIRECT, $status_comment, self::status_action_by_code("redirectRequest"), $internal = "Y");
        return array("", $status_comment);
    }

    public function returnRequestToInvestigator($lang = "ar")
    {
        $status_comment = "المنسق المكرم الرجاء إعادة النظر في الرد على هذا الطلب وملاحظة تعليق مشرف خدمة العملاء ";
        $this->changeStatus("returnRequestToInvestigator btn", self::$REQUEST_STATUS_ONGOING, $status_comment, self::status_action_by_code("returnRequestToInvestigator"), $internal = "Y");
        return array("", "تمت الإعادة للمنسق مع رسالة : " . $status_comment . ". يفضل أيضا أن يضع مشرف خدمة العملاء تعليقا فيه توجيها لسبب إرجاع الطلب إليه");
    }




    public function startRequest($lang = "ar", $caller = "crm-employee")
    {
        $status_comment = "لقد بدأ العمل على الطلب";

        // if level of investigator = starting => internal = W (all responses should be validated by supervisor before show to customer)
        $this->changeStatus("startRequest-" . $caller, self::$REQUEST_STATUS_ONGOING, $status_comment, self::status_action_by_code("startRequest"));
        return array("", $status_comment);
    }

    public function doneRequest($lang = "ar", $caller = "crm-employee")
    {
        $status_comment = "تم عمل المطلوب والرد على العميل";

        // if level of investigator = starting => internal = W (all responses should be validated by supervisor before show to customer)
        $this->changeStatus("doneRequest-" . $caller, self::$REQUEST_STATUS_DONE, $status_comment, self::status_action_by_code("doneRequest"));
        return array("", $status_comment);
    }

    public function cancelRequest($lang = "ar", $caller = "crm-employee")
    {
        if ($caller == "crm-controller-customer") $status_comment = "تم إلغاء التذكرة بناء على طلب العميل";
        else $status_comment = "تم إلغاء التذكرة من قبل موظف خدمة العملاء";
        $this->changeStatus("cancelRequest-$caller", self::$REQUEST_STATUS_CANCELED, $status_comment, self::status_action_by_code("cancelRequest"));
        return array("", $status_comment);
    }




    public function unCloseRequest($lang = "ar", $caller = "crm-employee")
    {
        $status_comment = "تم الغاء غلق الطلب";
        $resoObj = $this->changeStatus("unCloseRequest-$caller", self::$REQUEST_STATUS_DONE, $status_comment, self::status_action_by_code("unCloseRequest"));


        return array("", $status_comment);
    }

    public function needResponseApproval()
    {
        /**
         * @var Response $respObj
         */
        // عند غلق أي طلب اذا كانت آخر اجابة هي تحت التدقيق يتم تحويلها الى اجابة معتمدة
        $respObj = $this->getLastResponseCanBeApproved();
        if ($respObj) return $respObj->needApproval();
        return false;
    }


    public function approveResponse($lang = "ar", $caller = "crm-employee")
    {
        // عند غلق أي طلب اذا كانت آخر اجابة هي تحت التدقيق يتم تحويلها الى اجابة معتمدة
        $respObj = $this->getLastResponseCanBeApproved();
        if ($respObj) {
            $approved = $respObj->approveIfNotApproved($caller);
        } else $approved = false;

        if ($approved) return array("", "تم اعتماد الاجابة");
        else return array("لا يوجد اجابة في انتظار الاعتماد", "");
    }

    public function closeRequest($lang = "ar", $caller = "crm-employee")
    {
        // عند غلق أي طلب اذا كانت آخر اجابة هي تحت التدقيق يتم تحويلها الى اجابة معتمدة
        $respObj = $this->getLastResponseCanBeApproved();
        if ($respObj) $respObj->approveIfNotApproved($caller);

        $status_comment = "تم غلق الطلب";
        $internal = "N";
        $silent = false;
        $question_id = 0;
        $objOrgunit = null;
        $objme = AfwSession::getUserConnected();
        $objEmployee = ($objme) ? $objme->getEmployee() : null;

        $resp2Obj = $this->changeStatus("closeRequest-by-$caller", self::$REQUEST_STATUS_CLOSED, $status_comment, self::status_action_by_code("closeRequest"), $internal, $silent, $question_id, $objOrgunit, $objEmployee);


        return array("", $status_comment);
    }

    public function archiveRequest($lang = "ar", $caller = "crm-employee")
    {
        $status_comment = "تم أرشفة الطلب";
        $internal = "Y";
        $silent = false;
        $question_id = 0;
        $objOrgunit = null;
        $objme = AfwSession::getUserConnected();
        $objEmployee = ($objme) ? $objme->getEmployee() : null;

        $resoObj = $this->changeStatus("archiveRequest-by-$caller", self::$REQUEST_STATUS_IGNORED, $status_comment, self::status_action_by_code("archiveRequest"), $internal, $silent, $question_id, $objOrgunit, $objEmployee);


        return array("", $status_comment);
    }

    public function rejectRequest($lang = "ar")
    {
        $status_comment = "تم رفض الطلب";
        $internal = "N";
        $silent = false;
        $question_id = 0;
        $objOrgunit = null;
        $objme = AfwSession::getUserConnected();
        $objEmployee = ($objme) ? $objme->getEmployee() : null;

        $this->changeStatus("rejectRequest-byTheEmployee", self::$REQUEST_STATUS_REJECTED, $status_comment, self::status_action_by_code("rejectRequest"), $internal, $silent, $question_id, $objOrgunit, $objEmployee);
        return array("", $status_comment);
    }

    //@todo : is it necessary ?            
    // public function ignoreRequest($lang="ar")            
    // public static $REQUEST_STATUS_IGNORED = 9;            


    public function getMethodTitle($methodName, $lang = "ar")
    {
        if (($methodName == "cancelRequest") and $this->iamTheCustomer()) {
            return "أرغب في إلغاء هذا الطلب";
        }

        return self::$PUB_METHODS[$methodName]["title"];
    }

    public function getMethodTooltip($methodName, $lang = "ar")
    {
        /*
            if(($methodName=="cancelRequest") and $this->iamTheCustomer())
            {
                return "أرغب في إلغاء هذا الطلب";
            }*/

        return self::$PUB_METHODS[$methodName]["tooltip"];
    }



    public function methodAllowed($methodName)
    {
        $pbms = $this->getPublicMethods();
        // die("pbms=".var_export($pbms, true));
        foreach ($pbms as $pbm_code => $pbm_row) {
            if ($pbm_row["METHOD"] == $methodName) return true;
        }

        return false;
    }

    public static function nbDaysReactionByTicketAverage($nbDaysWorkByTicketAverage = 0, $orgunit_id = 0)
    {
        // @todo we need to create field hours_crm_reaction in request table
        if (!$nbDaysWorkByTicketAverage) $nbDaysWorkByTicketAverage = self::nbDaysWorkByTicketAverage($orgunit_id);
        // average work of customer to complete ticket data
        $avg_customer_work = round((5 + sin(date("m"))) * 10) / 10;
        $return = $nbDaysWorkByTicketAverage - $avg_customer_work;
        if ($return < 0.3) $return = 0.3;

        return $return;
    }



    public static function nbSurveyReadyTickets($orgunit_id = 0)
    {
        $date_start_stats = self::calcCrmDate_start_satisfaction();
        $date_end_stats = self::calcCrmDate_end_satisfaction();

        $server_db_prefix = AfwSession::currentDBPrefix();
        return AfwDatabase::db_recup_value("select count(*) from $server_db_prefix" . "crm.request where ($orgunit_id=0 or orgunit_id=$orgunit_id) and status_id=7 and request_date between '$date_start_stats' and '$date_end_stats'");
    }

    public static function nbClosedTickets($employee_id = 0, $orgunit_id = 0, $period = 30)
    {
        $date_start_stats = self::calc_special_period_date_start_stats($period);
        $server_db_prefix = AfwSession::currentDBPrefix();
        return AfwDatabase::db_recup_value("select count(*) from $server_db_prefix" . "crm.request where ($employee_id=0 or employee_id=$employee_id) and ($orgunit_id=0 or orgunit_id=$orgunit_id) and status_id=7 and request_date >= '$date_start_stats'");
    }


    public static function nbRespondedTicketsWithoutTaqib($employee_id = 0, $orgunit_id = 0, $period = 30)
    {
        $date_start_stats = self::calc_special_period_date_start_stats($period);
        $server_db_prefix = AfwSession::currentDBPrefix();
        // نستثني التعقيب نفسه كما نستثني الطلب المعقب عليه
        return AfwDatabase::db_recup_value("select count(*) from $server_db_prefix" . "crm.request where ($employee_id=0 or employee_id=$employee_id) and ($orgunit_id=0 or orgunit_id=$orgunit_id) and status_id in (5,7) and request_date >= '$date_start_stats' and (nb_taqibs = 0 or nb_taqibs is null)");
    }

    public static function nbRespondedTicketsWithTaqib($employee_id = 0, $orgunit_id = 0, $period = 30)
    {
        $date_start_stats = self::calc_special_period_date_start_stats($period);
        $server_db_prefix = AfwSession::currentDBPrefix();
        // نحسب التعقيب نفسه كما نحسب الطلب المعقب عليه
        return AfwDatabase::db_recup_value("select count(*) from $server_db_prefix" . "crm.request where ($employee_id=0 or employee_id=$employee_id) and ($orgunit_id=0 or orgunit_id=$orgunit_id) and status_id in (5,7) and request_date >= '$date_start_stats' and (nb_taqibs > 0)");
    }

    public static function pctClosedTicketsWithoutTaqib($employee_id = 0, $orgunit_id = 0, $period = 30)
    {
        // $date_start_stats = self::calc_date_start_stats();
        $without = self::nbRespondedTicketsWithoutTaqib($employee_id, $orgunit_id, $period);
        $with = self::nbRespondedTicketsWithTaqib($employee_id, $orgunit_id, $period);

        return self::calcPctRespondedTicketsWithoutTaqib($without, $with);
    }


    public static function calcPctRespondedTicketsWithoutTaqib($without, $with)
    {
        $total = $without + $with;

        if ($total > 0) return round($without * 100 / ($total));
        else return "N/A";
    }


    public static function nbDaysWorkByTicketAverage($orgunit_id = 0, $period = 30)
    {
        // nb hijri years
        /* $nb_hijri_years = 0.5;
        $date_start = AfwDateHelper::shiftHijriDate('', -round(354 * $nb_hijri_years)); */
        $date_start_stats = self::calc_special_period_date_start_stats($period);
        $server_db_prefix = AfwSession::currentDBPrefix();
        $return = AfwDatabase::db_recup_value("select avg(hours_investigator_work)/24 as avg 
            from $server_db_prefix" . "crm.request 
            where ($orgunit_id=0 or orgunit_id=$orgunit_id)
              and status_id in (5,6,7,8,9) and request_date > '$date_start_stats'");

        return round($return * 10) / 10;
    }


    private static function statusFather($curr_status)
    {
        if ($curr_status < 100) $curr_status_parent = $curr_status;
        elseif ($curr_status == 301) $curr_status_parent = 0;
        else $curr_status_parent = intval($curr_status / 100);

        return $curr_status_parent;
    }


    private static function statusMother($curr_status)
    {
        if ($curr_status < 100) $curr_status_parent = $curr_status;
        else $curr_status_parent = intval($curr_status / 100);

        return $curr_status_parent;
    }


    public static function getQsearchDefaultOptions()
    {
        $options = [];
        $options["records-in-page"] = 500;
        $all = AfwLanguageHelper::translateKeyword("ALL");
        $options["lengthMenu"] = '[[50, 100, 200, 300, 400, 500, -1], [50, 100, 200, 300, 400, 500, "' . $all . '"]]';

        return $options;
    }


    protected function getPublicMethods()
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();

        $objme = AfwSession::getUserConnected();

        $pbms = array();
        if ($objme and $objme->isAdmin()) {

            $methodConfirmationWarningEn = "You will update status of request depending on last response";
            $methodConfirmationWarning = AfwLanguageHelper::tt($methodConfirmationWarningEn, 'ar', 'crm');
            $methodConfirmationQuestionEn = "Are you sure ?";
            $methodConfirmationQuestion = AfwLanguageHelper::tt($methodConfirmationQuestionEn, 'ar', 'crm');

            $color = "red";
            $title_ar = "تحديث الحالة بحسب آخر الردود";
            $pbms["xart0B"] = array(
                "METHOD" => "updateRequestAsPerLastResponse",
                "COLOR" => $color,
                "LABEL_AR" => $title_ar,
                "PUBLIC" => true,
                "BF-ID" => "",
                "HZM-SIZE" => 12,
                'CONFIRMATION_NEEDED' => true,
                'CONFIRMATION_WARNING' => array('ar' => $methodConfirmationWarning, 'en' => $methodConfirmationWarningEn),
                'CONFIRMATION_QUESTION' => array('ar' => $methodConfirmationQuestion, 'en' => $methodConfirmationQuestionEn),
            );


            $color = "orange";
            $title_ar = "إعادة حساب ساعات عمل المنسق مع تقرير";
            $pbms["xart0B"] = array(
                "METHOD" => "updateHoursInvestigatorWork",
                "COLOR" => $color,
                "LABEL_AR" => $title_ar,
                "PUBLIC" => true,
                "BF-ID" => "",
                "HZM-SIZE" => 12,
            );


            if ((!$this->id) or ($this->isClosed())) {
                $color = "red";
                $title_ar = "تجهيز وارسال الاستبيان";
                $pbms["xcc13A"] = array(
                    "METHOD" => "linkWithSurveyPlateform",
                    "COLOR" => $color,
                    "EXECUTE-IN-RETRIEVE-MODE" => true,
                    "DISABLE-FOR-BALAGH_QSEARCH" => true,
                    "LABEL_AR" => $title_ar,
                    "PUBLIC" => true,
                    "BF-ID" => "",
                    "HZM-SIZE" => 12,
                );

                $color = "orange";
                $title_ar = "تصفير الاستبانة";
                $pbms["xhab0A"] = array(
                    "METHOD" => "resetSurveyForMe",
                    "COLOR" => $color,
                    "LABEL_AR" => $title_ar,
                    "PUBLIC" => true,
                    "BF-ID" => "",
                    "HZM-SIZE" => 12,
                );
            }

            if ((!$this->getVal("supervisor_id")) or $objme->isSuperAdmin()) {
                $color = "yellow";
                if (!$this->getVal("supervisor_id")) $title_ar = "تعيين مشرف على هذا الطلب";
                else $title_ar = "تغيير مشرف هذا الطلب";
                $pbms["xc143A"] = array(
                    "METHOD" => "assignAnotherAvailableSupervisor",
                    "COLOR" => $color,
                    "LABEL_AR" => $title_ar,
                    "PUBLIC" => true,
                    "BF-ID" => "",
                    "HZM-SIZE" => 12,
                );
            }
        }


        // $color = "green";
        // $title_ar = "xxxxxxxxxxxxxxxxxxxx"; 
        // $pbms["xc123B"] = array("METHOD"=>"methodName","COLOR"=>$color, "LABEL_AR"=>$title_ar, "ADMIN-ONLY"=>true, "BF-ID"=>"");

        $curr_status = intval($this->getVal("status_id"));

        if (self::$STATUS_MAP[$curr_status]) $curr_status_parent = $curr_status;
        else $curr_status_parent = self::statusMother(intval($this->getVal("status_id")));

        $curr_status_label = $this->decode("status_id");
        $log_arr = [];
        foreach (self::$STATUS_MAP[$curr_status_parent] as $methodName0 => $methodProps) {
            // if($methodName0 == "assignRequest") AfwRunHelper::safeDie("for $methodName0 after call to this->$itemsMethod() itemsList contain : ", "", true, $itemsList);
            $method_not_allowed_reason = array();
            $method_not_allowed_reason[] = "current_status : $curr_status_label($curr_status) => p$curr_status_parent ";

            list($method_allowed, $method_na_reason) = AfwDynamicPublicMethodHelper::checkMethodAllowed($methodProps, $methodName0, $this);
            if (!$method_allowed) $method_not_allowed_reason[] = "$methodName0 is not allowed " . $method_na_reason;
            else $method_not_allowed_reason[] = "$methodName0 is allowed";

            $log = implode(" -> ", $method_not_allowed_reason);
            if ($method_allowed) {
                $pbms = AfwDynamicPublicMethodHelper::splitMethodToMethodItems($pbms, self::$PUB_METHODS[$methodName0], $methodName0, $this, $log);
            } else {
            }

            $log_arr[] = $log;
        }

        // if($objme->id==1) 
        //    die("We are upgrading the system for you ..., please wait.<br>\nSTATUS_MAP LOG".var_export($log_arr,true)." pbms=".var_export($pbms,true));

        return $pbms;
    }


    /***************************************************************************************************
     ***************************************************************************************************
     *        
     *
     *                          STATUS MAP - END
     *                          
     *
     ***************************************************************************************************
     ***************************************************************************************************/

    protected function attributeCanBeEditedBy($attribute, $user, $desc)
    {
        if ($this->attributeIsForSupervisor($attribute)) {
            $reason = false;
            if (!$this->iamTheSupervisor()) $reason = " i am not the Supervisor : supervisor_id=" . $this->getVal("supervisor_id");
            return array((!$reason), $reason);
        }

        if ($this->attributeIsForCustomer($attribute)) {
            $reason = false;
            if (!$this->requestCustomerFieldsEditable()) $reason = "request is not editable, status not = 1";
            if (!$this->iamTheCustomer()) $reason = " i am not the customer : cust_id=" . $this->getVal("customer_id");
            return array((!$reason), $reason);
        }

        if ($this->attributeIsForClassificationAndStats($attribute)) {
            $reason = false;
            if ($this->isDone()) $reason = "request is done, status >= 5";
            if ((!$this->iamTheCustomer()) and (!$this->iamTheInvestigator()) and (!$this->iamTheSupervisor())) $reason = " i am not the customer : cust_id=" . $this->getVal("customer_id") . " and i am not the investigator : empl_id=" . $this->getVal("employee_id") . " and i am not the supervisor:sup_id=" . $this->getVal("supervisor_id");

            return array((!$reason), $reason);
        }

        return [true, ''];
    }


    public function requestCustomerFieldsEditable()
    {
        return ($this->requestIsDraft() or $this->requestIsToComplete());
    }




    public function attributeIsForClassificationAndStats($attribute)
    {
        $custAttr = ["service_category_id", "service_id", "related_request_code"];
        return in_array($attribute, $custAttr);
    }


    public function attributeIsForCustomer($attribute)
    {
        $custAttr = ["customer_type_id", "request_type_id", "region_id", "city_id", "other_city", "request_title", "request_for", "request_link", "request_text"];
        return in_array($attribute, $custAttr);
    }

    public function attributeIsForSupervisor($attribute)
    {
        $custAttr = ["orgunit_id", "region_id", "city_id", "other_city"];
        return in_array($attribute, $custAttr);
    }

    public function linkWithSurveyPlateform($lang = "ar")
    {
        $error = "";
        $sucess = "";
        try {
            list($error, $sucess) = CrmCustomerSurvey::surveyClosedTicket($this, $lang, true, true);
        } catch (Exception $e) {
            $error = "Exception : " . $e->getFile() . "::" . $e->getLine() . " : message : " . $e->getMessage() . " Trace : " . $e->getTraceAsString();
        } catch (Error $e) {
            $error = "Error     : " . $e->getFile() . "::" . $e->getLine() . " : message : " . $e->getMessage() . " Trace : " . $e->getTraceAsString();
        }

        return [$error, $sucess, ""];
    }


    /* 
         public function updateFromNartaqi($lang="ar")
         {
            
            global $batch_log_errors_arr, $batch_log_warnings_arr, $batch_log_infos_arr, $db_config, $db_arr;
             $file_dir_name = dirname(__FILE__);
             


            UfwBatch::disableEcho();

            require_once("$file_dir_name/../lib/hzm/db/hzm_db.php"); 
              
            require_once("$file_dir_name/../../../php_batch/nartaqi/nartaqi_crm_functions.php");
            $forced_ticket_number = $this->getVal("request_code");
            $result = nartaqi_to_crm_migrate_customers_and_requests_and_responses("$file_dir_name/../lib", $force_update_customer=true, $force_update_request=true, $force_update_response=true, $echo_log=true, $force_update_employee=true, $forced_ticket_number, $this);
            
            $nb_errors = $result["nb_errors"];
            $nb_warnings = $result["nb_warnings"];
            $nb_records = $result["nb_records"];
            $nb_new_cust = $result["new_cust"];
            $nb_upd_cust = $result["upd_cust"];
            $req_new = $result["req_new"];
            $req_upd = $result["req_upd"];
            $resp_new = $result["resp_new"];
            $resp_upd = $result["resp_upd"];
            
            $link_o_e = $result["link_o_e"];
            $max_updd = $result["max_updd"];
            $migration_start_date_time = $result["mig_date"];
            $error_text = "";
            $info_text = "";
            
            if($nb_errors) $error_text = "$nb_errors error(s) : " . UfwBatch::getErrors("\n<br>");
            if($nb_warnings) $info_text .= "$nb_warnings warning(s) : " . UfwBatch::getWarnings("\n<br>")."<br>";
            $info_text .= UfwBatch::getInfos("\n<br>")."<br>";
            
            return array($error_text, $info_text);
             
         }
         */


    public function stepsAreOrdered()
    {
        return false;
    }


    public function select_visibilite_horizontale($dropdown = false)
    {
        $objme = AfwSession::getUserConnected();
        $custme = AfwSession::getCustomerConnected($throwError = false);
        // temporaire jusqu a ajout du filtre date dans QSEARCH mode
        /*
                $this->where("request_date >= '14410810'");
                */

        if ($objme and $objme->isAdmin()) {
            // $request_date_limit = AfwDateHelper::shiftHijriDate("",-90);
            // $this->where("request_date >= '$request_date_limit'");
        } else {
            $request_date_limit = AfwDateHelper::shiftHijriDate("", -500);
            $empl_id = $objme ? $objme->getEmployeeId() : 0;
            $cust_id = $custme ? $custme->getId() : 0;

            $iam_general_supervisor = 0;
            $iam_supervisor = 0;
            if ($empl_id) $iam_general_supervisor = CrmObject::userIsGeneralSupervisor();
            if ($empl_id) $iam_supervisor = CrmObject::userIsSupervisor();



            // if the user is an employee 
            // he is allowed to see request if :
            // 1. he is a general supervisor 
            // or
            // 2. he is a supervisor
            // or 
            // 3. he is the current investigator of this request   

            $employee_allowed_to_see_request_cond =
                "($iam_general_supervisor>0 -- i am general supervisor
                   or $iam_supervisor>0 -- i am supervisor
                   or employee_id=$empl_id -- i am the investigator
                   )";

            // if the user authenticated is a customer
            // he is allowed to see request if owner of this request (requester)    
            $customer_allowed_to_see_request_cond = "customer_id = $cust_id";
            $this->where("(($empl_id>0 and $employee_allowed_to_see_request_cond) -- employee allowed to see request 
                                or ($cust_id > 0 and $customer_allowed_to_see_request_cond) -- i am the customer requester
                                )");

            // rafik : users other than super admin 
            $this->where("request_date >= '$request_date_limit'");
        }

        $selects = array();
        $this->select_visibilite_horizontale_default($dropdown, $selects);
    }



    public function calcTip_of_day($what = "value")
    {
        $tip_of_day_arr = [];
        if (CrmEmployee::daysNumberWithCrmOfAuthenticatedUser() < 90) {
            $tip_of_day_arr[] = ["ar" => "في هذا الإصدار الجديد انقر على متابعة للانتقال إلى شاشة الردود والتعليقات (مرحلة 2)", "en" => "In this new version, click Continue to move to the Replies and Comments screen (Step 2)"];
        }
        $countTOD = count($tip_of_day_arr);
        if (!$countTOD) return "";

        $lang = AfwSession::getSessionVar("current_lang");
        if (!$lang) $lang = "ar";

        $k = rand(0, $countTOD - 1);
        $tip_of_day = $tip_of_day_arr[$k][$lang];
        if (!$tip_of_day) $tip_of_day = "<!-- tip_of_day_arr[$k][$lang] from tip_of_day_arr = " . var_export($tip_of_day_arr, true) . "-- >";
        $html = "<div class='tip_of_day'>$tip_of_day</div>";

        return $html;
    }


    public function whoIsInCharge($status_id = 0)
    {
        return $this->calcMan("value", true, $status_id, true);
    }


    public function calcMan($what = "value", $showOnlyCode = false, $status_id = 0, $showAlsoId = false)
    {
        $return = "man";
        $lang = AfwLanguageHelper::getGlobalLanguage();
        if (!$status_id) $status_id = $this->getVal("status_id");
        $return_arr = [];
        $req_employee_id = $this->getVal("employee_id");
        $return_arr["man"] = $this->translateOperator("archive", $lang);
        $return_arr["empl"] = $this->showAttribute("employee_id");
        $return_arr["sss"] = $this->showAttribute("supervisor_id");
        $return_arr["cust"] = $this->translate("customer_id", $lang);

        $return_id_arr["man"] = "";
        $return_id_arr["empl"] = $this->getVal("employee_id");
        $return_id_arr["sss"] = $this->getVal("supervisor_id");
        $return_id_arr["cust"] = $this->getVal("customer_id");

        // NEW -  مسودة طلب جديد  
        if ($status_id == self::$REQUEST_STATUS_DRAFT) $return = "cust";

        // MISSED_INFO -  عودة للعميل لاستكمال البيانات
        if ($status_id == self::$REQUEST_STATUS_MISSED_INFO) $return = "cust";

        // MISSED_FILES -  عودة للعميل لاستكمال المرفقات
        if ($status_id == self::$REQUEST_STATUS_MISSED_FILES) $return = "cust";

        // SENT - طلب مرسل  للتحقيق
        if ($status_id == self::$REQUEST_STATUS_SENT) $return = $req_employee_id ? "empl" : "sss";


        // ASSIGNED - تم اسناده للموظف المختص
        if ($status_id == self::$REQUEST_STATUS_ASSIGNED) $return = "empl";

        // REDIRECT - طلب إعادة التحويل  
        if ($status_id == self::$REQUEST_STATUS_REDIRECT) $return = "sss";

        // RESPONSE UNDER REVISION - تدقيق الاجابة
        if ($status_id == self::$REQUEST_STATUS_RESPONSE_UNDER_REVISION) $return = "sss";

        // ONGOING - طلب تحت الإنجاز - جاري العمل
        if ($status_id == self::$REQUEST_STATUS_ONGOING) $return = "empl";

        // DONE - تمت الإجابة  
        if ($status_id == self::$REQUEST_STATUS_DONE) $return = "cust";

        // CANCELED - طلب ملغى  
        if ($status_id == self::$REQUEST_STATUS_CANCELED) $return = "sss";

        // CLOSED - طلب مغلق  
        if ($status_id == self::$REQUEST_STATUS_CLOSED) $return = "sss";

        // REJECTED - طلب مستبعد  
        if ($status_id == self::$REQUEST_STATUS_REJECTED) $return = "sss";

        // IGNORED - طلب تم تجاهله  
        if ($status_id == self::$REQUEST_STATUS_IGNORED) $return = "sss";



        if ($showOnlyCode) {
            if ($showAlsoId) {
                if ($return_id_arr[$return]) $return .= " (" . $return_id_arr[$return] . ")";
                return $return;
            } else return $return;
        } else return $return_arr[$return];
    }


    public function calcNotifications($what = "value")
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $html = "";
        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        if ($this->isSent()) {
            $request_date_h = AfwDateHelper::formatHijriDate($this->getVal("request_date"));
            $request_date = AfwDateHelper::hijriToGreg($this->getVal("request_date"));

            $request_time = $this->getVal("request_time");
            $title_new_request_sms = $this->tm("Request received approval notification", $lang);
            list($new_request_sms, $new_request_sms_subject) = UfwNotificationManager::prepareNotificationBody($this, "new_request", "sms", $lang);
            $html .= "<h1>$title_new_request_sms <div class='simple_datetime'>$request_date هـ $request_time </div><div class=\"sms-notif\">&nbsp;</div></h1><p class='sms notification'>$request_date_h : $new_request_sms_subject : $new_request_sms</p>";
        } else $html .= "reuqest not yet sent : status_reel_id = $status_reel_id";


        if ($this->isDone()) {
            if (true) {
                $token_arr = array(
                    "[title]" => $this->getVal("request_title"),
                    // "[first_name_ar]" => $custObj->getVal("first_name_ar"),
                    // "[crm_site_url]" => AfwSession::config("crm_site_url", "[crm-site]"),
                );

                $file_dir_name = dirname(__FILE__);
                include("$file_dir_name/../tpl/template_sms_news.php");
                if ($sms_body_arr[$lang]) {
                    $respObj = $this->getLastResponse();
                    $response_id = $respObj->getVal("id");
                    $response_date_h = AfwDateHelper::formatHijriDate($respObj->getVal("response_date"));
                    $response_date = AfwDateHelper::hijriToGreg($respObj->getVal("response_date"));
                    $response_time = $respObj->getVal("response_time");
                    $sms_body = $this->decodeTpl($sms_body_arr[$lang], array(), $lang, $token_arr);
                    $title_new_response_sms = $this->tm("New response received notification", $lang);
                    $html .= "<h1>$title_new_response_sms <div class='simple_datetime'>$response_date هـ $response_time</div><div class=\"sms-notif\">&nbsp;</div></h1><p class='sms notification'>$response_date_h : $sms_body</p><br>";
                } else {
                }
            }
        } else $html .= "<!-- request not yet done : status_reel_id = $status_reel_id -->";



        if ($this->isClosed()) {
            $my_survey_url = $this->mySurveyUrl();
            if ($my_survey_url) {
                $token_arr = array(
                    "[title]" => $this->getVal("request_title"),
                    "[survey_url]" => $my_survey_url,
                    "[type]" => $this->showAttribute("request_type_id", null, true, $lang),
                    "[code]" => $this->getVal("request_code"),
                );
                $file_dir_name = dirname(__FILE__);
                include("$file_dir_name/../tpl/template_sms_survey.php");
                if ($sms_body_arr[$lang]) {
                    // $respObj = $this->getLastResponse();
                    // $response_id = $respObj->getVal("id");
                    // $response_date_h = AfwDateHelper::formatHijriDate($respObj->getVal("response_date"));
                    $status_date = AfwDateHelper::hijriToGreg($this->getVal("status_date"));
                    $status_date_h = AfwDateHelper::formatHijriDate($this->getVal("status_date"));
                    $status_time = $this->getVal("status_time");
                    $sms_body = $this->decodeTpl($sms_body_arr[$lang], array(), $lang, $token_arr);
                    $title_notif = $this->tm("survey participation notification", $lang);
                    $html .= "  <h1>$title_notif 
                                           <div class='simple_datetime'>$status_date هـ $status_time</div>
                                           <div class=\"sms-notif\">&nbsp;</div>
                                    </h1>
                                    <p class='sms notification'>$status_date_h : $sms_body</p>
                                    <br>";
                } else {
                }
            }
        } else $html .= "<!-- request not yet closed : status_reel_id = $status_reel_id -->";

        return $html;
    }

    public function calcResponse_all($what = "value")
    {
        $responseList = $this->get("responseList");
        //if(count($responseList)>0) die(var_export($responseList,true));
        $res = "";

        foreach ($responseList as $responseItem) {
            $response_text = $responseItem->getVal("response_text");
            $employee = $responseItem->showAttribute("employee_id");
            $response_date = $responseItem->getVal("response_date");
            if ($response_text) {
                if ($res) $res .= "\n\r";
                $res .= "في " . $response_date . " رد $employee : " . $response_text;
            }
        }


        return $res;
    }

    public function calcPrio_icon()
    {
        if ($this->getVal("request_priority") == 1) {
            return "<img lbl='no-ajax' src='../lib/images/ultra-urgent.png' width='24' heigth='24' data-toggle='tooltip' data-placement='bottom' title='هذا الطلب تم تصنيفه بأولوية عالية' data-original-title='هذا الطلب تم تصنيفه بأولوية عالية جدا' class='red-tooltip'>";
        } elseif ($this->getVal("request_priority") == 2) {
            return "<img lbl='no-ajax' src='../lib/images/urgent.png' width='24' heigth='24' data-toggle='tooltip' data-placement='bottom' title='هذا الطلب تم تصنيفه بأولوية عالية' data-original-title='هذا الطلب تم تصنيفه بأولوية عالية' class='red-tooltip'>";
        } else {
            return "";
        }
    }

    public function calcSurvey_icon()
    {
        $url = "#";
        if ($this->sureIs("survey_sent") or $this->sureIs("survey_opened")) {
            $url = $this->mySurveyUrl();
            if ($this->sureIs("survey_opened")) {
                $label = "تمت المشاركة في الاستبانة";
                $icon = "survey";
            } else {
                $label = "تم فقط ارسال الاستبانة";
                $icon = "survey-not-opened";
            }
        } else {
            $label = "لم يتم بعد ارسال الاستبانة";
            $icon = "survey-not-sent";
        }

        return "<a target='_crm_survey' href='$url'><img lbl='no-ajax' src='../lib/images/$icon.png' width='24' heigth='24' data-toggle='tooltip' data-placement='bottom' title='$label' data-original-title='$label' class='red-tooltip'></a>";
    }

    public function beforeMaj($id, $fields_updated)
    {

        if ((!$fields_updated["request_priority"]) and ($this->calcRequest_late() or $this->sureIs("is_balagh"))) {
            $this->set("request_priority", 1);
        }

        if (!$this->getVal("request_date")) {
            $this->set("request_date", AfwDateHelper::currentHijriDate());
            $this->set("request_time", date("H:i:s"));
            $this->set("status_date", AfwDateHelper::currentHijriDate());
            $this->set("status_time", date("H:i:s"));
        }

        /* RB 06/2025 : not very clear not very logic
                if((!$fields_updated["orgunit_id"]) and (!$this->getVal("employee_id")))
                {
                    $this->assignAuthenticatedUserAsInvestigator();
                }*/

        return true;
    }


    public function isDraft()
    {
        return $this->requestIsDraft();
    }

    public function requestIsToComplete()
    {
        $status_reel_id = intval($this->getVal("status_id"));
        return (($status_reel_id == self::$REQUEST_STATUS_MISSED_FILES)
            or ($status_reel_id == self::$REQUEST_STATUS_MISSED_INFO));
    }

    public function requestIsDraft()
    {

        $status_reel_id = self::statusFather(intval($this->getVal("status_id")));
        return ($status_reel_id <= self::$REQUEST_STATUS_DRAFT);
    }



    public function isToComplete()
    {
        return $this->requestIsToComplete();
    }

    public function hasMissedFiles()
    {
        $status_reel_id = intval($this->getVal("status_id"));
        return ($status_reel_id == self::$REQUEST_STATUS_MISSED_FILES);
    }


    /*

        public function assignRandomSupervisor($commit=true) 
        {
            $supervisor_id = $this->getVal("supervisor_id");

            if(!$supervisor_id)
            {
                $allSupervisors_arr = $this->getAllSupervisors();

                $sup_rand = rand(0, count($allSupervisors_arr)-1);
                
                if($allSupervisors_arr[$sup_rand]) 
                {
                    $this->set("supervisor_id", $allSupervisors_arr[$sup_rand]->id);
                    if($commit) $this->commit();

                    return $this->het("supervisor_id");
                }
            }


            return null;

        }


        public function getAllSupervisors()
        {
           
            $general_company_id = AfwSession::config("general_company_id", 0);

            if(!$general_company_id) return array();

            return Employee::loadAllByJobrole($general_company_id, self::$JOB_ROLE_CRM_SUPERVISOR, $byId=false);
            
            
        }
*/

    public function calcDate_limit_late()
    {
        $late_days = CrmOrgunit::getGlobalCRMCenter()->getVal("late_days");
        return AfwDateHelper::shiftHijriDate("", -$late_days);
    }

    public function calcDate_start_perf()
    {
        $start_period = CrmOrgunit::getGlobalCRMCenter()->getVal("perf_stats_days");
        return AfwDateHelper::shiftHijriDate("", -$start_period);
    }

    public function calcDate_start_perf_greg()
    {
        $start_period = CrmOrgunit::getGlobalCRMCenter()->getVal("perf_stats_days");
        return AfwDateHelper::shiftGregDate("", -$start_period);
    }

    public function calcDate_end_perf()
    {
        return AfwDateHelper::currentHijriDate();
    }

    public function calcDate_end_perf_greg()
    {
        return date("Y-m-d");
    }


    public function calcDate_start_stats()
    {
        return self::calc_date_start_stats();
    }


    public static function calc_date_start_stats()
    {
        $period = intval(CrmOrgunit::getGlobalCRMCenter()->getVal("standard_stats_days"));

        if (is_integer($period) and ($period > 0)) return AfwDateHelper::shiftHijriDate("", -$period);
        else return AfwDateHelper::shiftHijriDate("", -90); // die(" CrmOrgunit::getGlobalCRMCenter()->getVal(standard_stats_days) = [$period]"); // 
    }

    public function calcDate_start_stats_greg()
    {
        $period = intval(CrmOrgunit::getGlobalCRMCenter()->getVal("standard_stats_days"));
        if (is_integer($period) and $period > 0) return AfwDateHelper::shiftGregDate("", -$period);
        else return AfwDateHelper::shiftHijriDate("", -90);
    }

    public function calcDate_end_stats()
    {
        return AfwDateHelper::shiftHijriDate("", -1);
    }

    public function calcDate_end_stats_greg()
    {
        return AfwDateHelper::shiftGregDate("", -1);
    }



    public function calcRequest_done($what = "value")
    {
        $return = $this->isExecuted() ? 1 : 0;
        $lang = AfwLanguageHelper::getGlobalLanguage();
        return ($what == "value") ? $return : self::name_of_boolean($return, $lang);
    }

    /**
     * @return int total work period for this ticket in hours 
     *             calculated between assign date and now if assigned or 
     *             calculated between request date and now if not yet assigned
     */
    public function totalWorkPeriodInHours($round = true, $report = false)
    {
        return $this->totalWorkPeriodInUnit("hours", $round, $report);
    }

    public function totalWorkPeriodInUnit($unit = "days", $round = true, $report = false)
    {
        $status_hdate = "";
        $status_time = "";
        $response_hdate = "";
        $response_time = "";
        $close_hdate =  $this->getVal("status_date");
        $close_time = $this->getVal("status_time");
        $request_hdate = $this->getVal("request_date");
        $request_time = $this->getVal("request_time");
        if($this->isDone()) {
            $response_hdate = $status_hdate = $this->getVal("response_date");
            $response_time = $status_time = $this->getVal("response_time");
            if(!$status_hdate) {
                $status_hdate =  $this->getVal("status_date");
                $status_time = $this->getVal("status_time");
            }
        }
        
        if(!$status_hdate) {
            $status_hdate =  AfwDateHelper::currentHijriDate();
        }

        if(!$status_time) {
            $status_time = date("H:i:s");
        }
        

        $assign_hdate = $this->getVal("assign_date");
        $assign_time = $this->getVal("assign_time");
        if($assign_hdate > $close_hdate) {
            if($response_hdate) {
                list($assign_hdate, $assign_time) = AfwDateHelper::hijriDateMiddle($request_hdate, $request_time, $response_hdate, $response_time);
            }
            else {
                // by default it has been assigned same day
                $assign_hdate = $request_hdate;
                $assign_time = ($request_time > "22:00:00") ? $request_time : "22:00:00";
            }
            
            $this->set("assign_date", $assign_hdate);
            $this->set("assign_time", $assign_time);
            $this->commit();
        }

        if($assign_hdate > $status_hdate) {
            $assign_hdate = "";
        }
        if (!$assign_hdate) {
            $assign_hdate = $this->getVal("request_date");
            $assign_time = $this->getVal("request_time");
        }
        $return = AfwDateHelper::hijriDateTimeDiff($status_hdate, $status_time, $assign_hdate, $assign_time, $round, $unit);
        if ($report) {
            $status_en = $this->decode("status_id", '', false, 'en');
            return "$return = (status[$status_en] = $status_hdate $status_time) - (assign = $assign_hdate $assign_time)";
        }
        return $return;
    }

    /**
     * @return int total work period for this ticket in days 
     *             calculated between assign date and now if assigned or 
     *             calculated between request date and now if not yet assigned
     */
    public function totalWorkPeriodInDays($round = true, $report = false)
    {
        return $this->totalWorkPeriodInUnit("days", $round, $report);

        /* also supervisor if who i n charge change to cutomer and after to employee
           and finally back to supervisor, we should calculate the total work period between 
           the last assign date and now, not between the first request date and now then it will be wrong
           assign date and time now change every time the request who in charge change, 
           so we can use the last assign date and time to calculate the total work period as above
        if (
            $this->getVal("orgunit_id")
            and $this->getVal("employee_id")
            and ($this->getVal("orgunit_id") != self::$CRM_CENTER_ID)
            and $this->getVal("assign_date")
            and $this->getVal("assign_time")
        ) {
            $assign_hdate = $this->getVal("assign_date");
            $assign_time = $this->getVal("assign_time");
            $return = AfwDateHelper::hijriDateTimeDiff($status_hdate, $status_time, $assign_hdate, $assign_time, $round);
            if ($report) {
                $status_en = $this->decode("status_id", '', false, 'en');
                return "$return = (status[$status_en] = $status_hdate $status_time) - (assign = $assign_hdate $assign_time)";
            }
            return $return;
        } else {
            $request_hdate = $this->getVal("request_date");
            $request_time = $this->getVal("request_time");
            $return = AfwDateHelper::hijriDateTimeDiff($status_hdate, $status_time, $request_hdate, $request_time, $round);
            if ($report) {
                $status_en = $this->decode("status_id", '', false, 'en');
                return "$return = (status[$status_en] = $status_hdate $status_time) - (request = $request_hdate $request_time)";
            }
            return $return;
        }*/
    }


    public static function lateRequestsCount($orgunit_id = 0, $period = 30)
    {
        $date_start_stats = self::calc_special_period_date_start_stats($period);
        // $late_days = $this->maxResponsePeriod();
        $obj = new Request();
        // for request date we accept 4 times late period because we consider redirections, customer data incomplete, etc...
        // $request_date_limit_late = AfwDateHelper::shiftHijriDate('', -4 * $late_days);
        // but for status date should be only one period date because it change at any action taken on status
        // $status_date_limit_late = AfwDateHelper::shiftHijriDate('', -$late_days);
        if ($orgunit_id) $obj->where("orgunit_id = $orgunit_id");
        $obj->where("request_date >= '$date_start_stats'");
        $obj->where("is_late = 1");
        return $obj->count();
    }


    /**
     * عدد الأيام الأقصى للرد على العميل قبل أن يعتبر الطلب متأخرا
     * القيمة تأخذ من إعدادات مركز الاتصال CRM Center في الحقل "late_days"
     **/
    public function maxResponsePeriod()
    {
        $return = 0;
        $crmOrgunit = $this->calcCrm_orgunit_id('object');
        if ($crmOrgunit) $return = $crmOrgunit->getVal("late_days");
        if (!$return) $return = CrmOrgunit::getGlobalCRMCenter()->getVal("late_days");
        return $return;
    }

    public function calcRequest_late($what = "value")
    {

        if ($this->isExecuted()) $return = 0;
        else $return = ($this->totalWorkPeriodInDays() > $this->maxResponsePeriod()) ? 1 : 0;
        $lang = AfwLanguageHelper::getGlobalLanguage();
        return ($what == "value") ? $return : self::name_of_boolean($return, $lang);
    }

    public function calcRequest_very_late($what = "value")
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        if ($this->isExecuted()) $return = 0;
        else $return = ($this->totalWorkPeriodInDays() > 2 * $this->maxResponsePeriod()) ? 1 : 0;

        return ($what == "value") ? $return : self::name_of_boolean($return, $lang);
    }

    /**
     * days_retard : عدد أيام التأخير على التذكرة
     **/
    public function calcDays_retard()
    {
        $return = $this->totalWorkPeriodInDays() - $this->maxResponsePeriod();
        if ($return <= 0) return 0;
        else return $return;
    }

    public function calcDays_investigator()
    {
        $hours_investigator_work = $this->getVal("hours_investigator_work");
        if (!$hours_investigator_work or !is_numeric($hours_investigator_work)) $hours_investigator_work = 0;
        return round($hours_investigator_work / 24);
    }


    public function calcRequest_ongoing($what = "value")
    {
        if ($this->isExecuted()) $return = 0;
        else $return = 1 - $this->calcRequest_late();


        $lang = AfwLanguageHelper::getGlobalLanguage();
        return ($what == "value") ? $return : self::name_of_boolean($return, $lang);
    }

    public function informCustomerBySMS($message, $lang)
    {


        $inform_customer_by_sms_about_status_change = AfwSession::config("inform_customer_by_sms", false);
        if ($inform_customer_by_sms_about_status_change and ($the_customer = $this->hetCustomer())) {
            $the_customer->getVal("mobile");
            $simulate_sms_to_mobile = AfwSession::config("simulate_sms_to_mobile", null);
            if ($simulate_sms_to_mobile) $sms_mobile = $simulate_sms_to_mobile;
            else $sms_mobile = $the_customer->getVal("mobile");


            $sms_mobile = AfwFormatHelper::formatMobile($sms_mobile);

            // send SMS to customer       
            if ($sms_mobile and AfwFormatHelper::isCorrectMobileNum($sms_mobile)) {
                list($sms_ok, $sms_info) = UfwSmsSender::sendSMS($sms_mobile, $message);
                if ($sms_ok) {
                    AfwSession::pushInformation(AfwLanguageHelper::tt("Customer has been informed by sms about this status change", $lang));
                } else {
                    AfwSession::pushWarning(AfwLanguageHelper::tt("Customer can't be informed, error : ", $lang) . $sms_info);
                }
            } else {
                AfwSession::pushWarning(AfwLanguageHelper::tt("Customer hasn't a valid mobile number", $lang) . " [$sms_mobile]");
            }
        }
    }





    public static function decodePerf($perf_level)
    {
        if ($perf_level == "very_poor") return "غير مرضي";
        if ($perf_level == "poor") return "ضعيف";
        if ($perf_level == "good") return "مقبول";
        if ($perf_level == "excellent") return "جيد";
        if ($perf_level == "perfect") return "ممتاز";
        return "????";
    }

    /**
     * @param array $rowPerf
     */

    public static function getPerf($rowPerf, $formatted = false)
    {
        // ex of $rowPerf
        // array ( 'orgunit_id' => '70', 'count_request' => 99, 'is_request' => '0', 'is_enquiry' => '89', 'is_complaint' => '7', 'is_suggestion' => '1', 'is_support' => '2', 'request_done' => '3', 'request_late' => '43', 'request_ongoing' => '53', )
        // got frpm die("getPerf(rowPerf=".var_export($rowPerf,true).")");

        $count_request = $rowPerf["count_request"];
        $request_done = $rowPerf["is_done"];
        $request_late = $rowPerf["is_late"];



        $perf_perf = $request_done - 0.8 * $request_late;
        if ($perf_perf < 0) $perf_perf = 0;

        if (!$count_request) {
            $pct_level = 100;
            $pct_level_comment = "no request";
        } else {
            $pct_level = round(($perf_perf * 100 / $count_request) * 10) / 10;
            $pct_level_comment = "@doc : pef-rule 1 : calcul of pct : perf_perf = request_done - 0.8*request_late, ex: $request_done - 0.8*$request_late = $perf_perf , => pct_level = perf_perf*100/count_request => ex : $perf_perf*100/$count_request = $pct_level";
        }



        if (($request_late == 0)) {   // @removed by rafik and (($request_done > 0) or ($count_request < 3))
            // منسق جديد ليس عنده تأخير واسندت له 
            // طلبات كثيرة لم يبدأ فيها بعد تم تقييمه غير مرضي !  ما يصلح
            if ($pct_level < 50) {
                $pct_level = 50;
                $pct_level_comment = "@doc : perf-rule 2 : no late MIN pct = 50";
            }
        }


        if (($request_late > 0) or ($request_done == 0)) {
            $pct_level -= 0.5 * $request_late;
            if ($pct_level > 50) {
                $pct_level = 50;
                $pct_level_comment = "@doc : perf-rule 3 : nothing done or there's late MAX pct = 50";
            }
        }

        if (($request_late <= 2) and (($request_done > 0) or ($count_request < 5))) {
            if ($pct_level < 30) {
                $pct_level = 30;
                $pct_level_comment = "@doc : perf-rule 4 : no too much late MIN pct = 30";
            }
        }

        if ($pct_level < 0) $pct_level = 0;
        if ($pct_level > 100) $pct_level = 100;


        $perf_level = "very_poor";

        if ($pct_level >= 30) {
            $perf_level = "poor";
        }

        if ($pct_level >= 50) {
            $perf_level = "good";
        }

        if ($pct_level >= 75) {
            $perf_level = "excellent";
        }

        if ($pct_level >= 90) {
            $perf_level = "perfect";
        }


        if (!$formatted) return $perf_level;

        $perf_level_display = self::decodePerf($perf_level);

        return "<div data=\"$pct_level : $pct_level_comment\" class=\"stats_perf perf_$perf_level\">$perf_level_display</div>";
    }


    public function afterInsert($id, $fields_updated, $disableAfterCommitDBEvent = false)
    {
        $customerObjme = $this->hetCustomer();
        if ($customerObjme) {
            $customerObjme->set("last_request_date", AfwDateHelper::currentHijriDate());
            $customerObjme->commit();
        }
    }


    protected function becomePrio($old_prio, $new_prio)
    {
        if ($old_prio == 1) return false;
        if ($old_prio == 2) return false;

        if ($new_prio == 1) return true;
        if ($new_prio == 2) return true;

        return false;
    }

    public function afterMaj($id, $fields_updated)
    {
        self::lookIfInfiniteLoop();
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $objme = AfwSession::getUserConnected();
        // send mail to investigator if is there
        $request_id =  $this->id;
        $title = $this->getVal("request_title");
        $body = $this->getVal("request_text");
        $subject = "";
        $res = [];
        $old_request_priority = 0; // no way to get here in after maj (seems working only in before Maj)
        if (($fields_updated["employee_id"] or $fields_updated["request_priority"]) and $this->becomePrio($old_request_priority, $this->getVal("request_priority"))) {
            $employeeInvestigObj = $this->het("employee_id");
            if ($employeeInvestigObj) {
                $employeeInvestigEmail = $employeeInvestigObj->getVal("email");
                if ($employeeInvestigEmail) {


                    try {
                        $to_email_arr = array();
                        $to_email_arr[] = $employeeInvestigEmail;

                        $subject = AfwLanguageHelper::tt("urgent : High priority ticket has been assigned to you, titled", $lang) . " [" . AfwStringHelper::truncateArabicJomla($title, 20) . "]";

                        $bodyHtml = "";
                        $bodyHtml .= "<h3>$subject</h3><br>";
                        $bodyHtml .= AfwLanguageHelper::tt("Ticket subject", $lang) . " : $title<br>";
                        $bodyHtml .= "<h4><b>" . AfwLanguageHelper::tt("Ticket body", $lang) . " : </b></h4><br>";
                        $bodyHtml .= "<p>" . $body . "</p>";

                        $res = UfwMailer::htmlSimpleMail("CRM-V2", "ticket-$request_id", $to_email_arr, $subject, $bodyHtml, $lang);
                    } catch (Exception $e) {
                        AfwSession::pushError(AfwLanguageHelper::tt("failed to inform investigator by email : ", $lang) . $e->getMessage());
                    }

                    // if very High priority, than SMS to investigator also 
                    if ($this->getVal("request_priority") == 1) {
                        $simulate_sms_to_mobile = AfwSession::config("simulate_sms_to_mobile", null);

                        if ($simulate_sms_to_mobile) $sms_mobile = $simulate_sms_to_mobile;
                        else $sms_mobile = $employeeInvestigObj->getVal("mobile");


                        $sms_mobile = AfwFormatHelper::formatMobile($sms_mobile);

                        // send SMS to customer       
                        if ($sms_mobile and AfwFormatHelper::isCorrectMobileNum($sms_mobile)) {
                            list($sms_ok, $sms_info) = UfwSmsSender::sendSMS($sms_mobile, $subject);
                            if ($sms_ok) {
                                AfwSession::pushInformation(AfwLanguageHelper::tt("Investigator has been informed by sms about this prio", $lang));
                            } else {
                                AfwSession::pushWarning(AfwLanguageHelper::tt("Investigator can't be informed, error : ", $lang) . $sms_info);
                            }
                        } else {
                            AfwSession::pushWarning(AfwLanguageHelper::tt("Investigator hasn't a valid mobile number", $lang) . " [$sms_mobile]");
                        }
                    }

                    if ($res["result"]) {
                        AfwSession::pushInformation(AfwLanguageHelper::tt("Investigator has been informed by email about this prio", $lang));
                    } else {
                        $error_text_to_push = AfwLanguageHelper::tt("Investigator can't be informed", $lang);
                        if (($objme and $objme->isSuperAdmin()) or (AfwSession::config("MODE_DEVELOPMENT", false))) {
                            $error_text_to_push .= " : " . $res["error"];
                            $error_text_to_push .= AfwLanguageHelper::tt("sending to customer via following email address", $lang) . " : " . $employeeInvestigEmail;
                        }


                        AfwSession::pushError($error_text_to_push);
                    }
                } else {
                    AfwSession::pushLog("employee assigned " . $employeeInvestigObj->getDisplay($lang) . " hasn't an email");
                }
            } else {
                AfwSession::pushLog("no  employee assigned to send him email");
            }
        } else {
            AfwSession::pushLog("employee changed = [" . $fields_updated["employee_id"] . "] prio changed = [" . $fields_updated["request_priority"] . "] new prio = " . $this->getVal("request_priority"));
        }

        if ($fields_updated["orgunit_id"]) {
            $crmEmplAlreadyExists = CrmEmployee::checkExistance($this->getVal("orgunit_id"), $this->getVal("employee_id"));
            if ((!$crmEmplAlreadyExists) or (!$crmEmplAlreadyExists->isActive())) {
                if ($this->getVal("orgunit_id") > 0) {

                    $invest = $this->assignBestAvailableInvestigator($lang, false);
                    if (!$invest) {
                        $orgObj = $this->het("orgunit_id");
                        $this->setForce("employee_id", 0);
                        $status_comment = $this->tm("No available Investigator in this orgunit", $lang) .
                            " : " . $orgObj->getDisplay($lang);
                        $this->setForce("status_comment", $status_comment);
                        $this->commit();
                        if ($objme and ($orgObj->id != CrmOrgunit::$MAIN_CUSTOMER_SERVICE_DEPARTMENT_ID)) {
                            AfwSession::pushWarning(AfwLanguageHelper::tt("No investigator available for this organization", $lang) . " : " . $orgObj->getDisplay($lang));
                        }
                    } else {
                        //
                    }
                }
            }
        }

        if ($fields_updated["service_satisfied"]) {
            $customerObj = $this->hetCustomer();
            if ($customerObj) {
                $customerObj->set("service_satisfied", $this->getVal("service_satisfied"));
            }
        }

        if ($fields_updated["pb_resolved"]) {
            $customerObj = $this->hetCustomer();
            if ($customerObj) {
                $customerObj->set("pb_resolved", $this->getVal("pb_resolved"));
            }
        }
    }


    public static function resetAssignSupervisors($lang = "ar")
    {
        return self::assignSupervisorForNonAssigned($reset = true, $silent = true, $lang);
    }

    public static function silentAssignSupervisorForNonAssigned($lang = "ar", $limit = "200")
    {
        return self::assignSupervisorForNonAssigned($reset = true, $silent = true, $lang, $limit, $jobContext = "silentAssignSupervisorForNonAssigned");
    }

    public static function silentCloseOldDoneRequests($lang = "ar", $limit = "200")
    {
        return self::closeOldDoneRequests($silent = true, $lang, $limit);
    }

    public static function silentArchiveOldRequests($lang = "ar", $limit = "200")
    {
        return self::archiveOldRequests($silent = true, $lang, $limit, $jobContext = "silentArchiveOldRequests");
    }



    public static function silentBootstrapBlockedRequests($lang = "ar", $limit = "100")
    {
        return self::bootstrapBlockedRequests($silent = true, $lang, $limit);
    }

    public function restoreResponsibleIfLost($lang = "ar")
    {
        $rt = $this->responsibleType();

        if ($rt == "empl") {
            return $this->restoreInvestigatorIfLost($lang);
        }

        if ($rt == "sss") {
            return $this->restoreSupervisorIfLost($lang);
        }

        return ["", "nothing to restore"];
    }

    public function restoreSupervisorIfLost($lang = "ar")
    {
        $request_id = $this->id;
        if ($request_id > 0) {
            $return = self::restoreSupervisorLostRequests($silent = true, $lang, $limit = 1, $request_id);
            $this->reloadMe();
            return $return;
        } else {
            return ['restoreSupervisorLostRequests : nothing to do without request_id', ''];
        }
    }

    public function restoreInvestigatorIfLost($lang = "ar")
    {
        $request_id = $this->id;
        if ($request_id > 0) {
            $return = self::restoreLostRequests($silent = true, $lang, $limit = 1, $request_id);
            $this->reloadMe();

            return $return;
        } else {
            return ['restoreInvestigatorIfLost : nothing to do without request_id', ''];
        }
    }


    public static function restoreSupervisorLostRequests($silent = false, $lang = "ar", $limit = "100", $request_id = 0)
    {
        $server_db_prefix = AfwSession::config("db_prefix", "default_db_");
        $obj = new Request();
        $obj->where("$request_id = 0 or id = $request_id");
        $obj->where("status_id in (" . self::$REQUEST_STATUSES_ONGOING_SUPERVISOR . ")");
        // $obj->where("status_id in (" . self::$REQUEST_STATUSES_ONGOING_INVESTIGATOR . ")");
        // The condition below means that this reuqest is not assigned or assigned to an employee deleted or disable or not an inverstigator
        $obj->where("me.supervisor_id is null or me.supervisor_id = 0 or me.supervisor_id not in (select employee_id 
                                            from " . $server_db_prefix . "crm.crm_employee ce 
                                            where ce.orgunit_id = " . CrmOrgunit::$MAIN_CUSTOMER_SERVICE_DEPARTMENT_ID . "
                                              and ce.active='Y' 
                                              and ce.admin = 'Y')");

        $reqList = $obj->loadMany($limit);

        $errors_arr = array();
        $infos_arr = array();

        /**
         * @var Request $reqItem
         */

        foreach ($reqList as $reqItem) {


            list($err, $info) = $reqItem->assignBestAvailableSupervisor($lang, true);

            if ($err) $errors_arr[] = $err;
            if ($info) $infos_arr[] = $info;
        }

        $nb_errs = count($errors_arr);

        $infos_arr[] = "restored " . count($reqList) . " request(s) with $nb_errs error(s)";

        if ((!$silent) and (count($errors_arr) > 0)) {
            AfwSession::pushError(implode("<br>", $errors_arr));
        }

        if ((!$silent) and (count($infos_arr) > 0)) {
            AfwSession::pushInformation(implode("<br>", $infos_arr));
        }

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }


    public static function silentRestoreLostRequests($lang = "ar", $limit = "100")
    {
        $errors_arr = array();
        $infos_arr = array();

        $silent = true;

        list($err, $info) = self::restoreLostRequests($silent, $lang, $limit);
        if ($err) $errors_arr[] = $err;
        if ($info) $infos_arr[] = $info;

        list($err, $info) = self::restoreSupervisorLostRequests($silent, $lang, $limit);
        if ($err) $errors_arr[] = $err;
        if ($info) $infos_arr[] = $info;

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }

    public static function restoreLostRequests($silent = false, $lang = "ar", $limit = "100", $request_id = 0)
    {
        $server_db_prefix = AfwSession::config("db_prefix", "default_db_");
        $obj = new Request();
        $obj->where("status_id in (" . self::$REQUEST_STATUSES_ONGOING_INVESTIGATOR . ")");
        $obj->where("$request_id = 0 or id = $request_id");
        // $obj->where("status_id in (" . self::$REQUEST_STATUSES_ONGOING_INVESTIGATOR . ")");
        // The condition below means that this reuqest is not assigned or assigned to an employee deleted or disable or not an inverstigator
        $obj->where("me.employee_id is null or me.employee_id = 0 or me.employee_id not in (select employee_id 
                                            from " . $server_db_prefix . "crm.crm_employee ce 
                                            where ce.orgunit_id = me.orgunit_id 
                                              and ce.active='Y' 
                                              and ce.admin != 'Y')");

        $reqList = $obj->loadMany($limit);

        $errors_arr = array();
        $infos_arr = array();

        /**
         * @var Request $reqItem
         */

        foreach ($reqList as $reqItem) {

            list($err, $info) = $reqItem->assignBestAvailableInvestigator($lang, true);
        }

        $nb_errs = count($errors_arr);

        $infos_arr[] = "restored " . count($reqList) . " request(s) with $nb_errs error(s)";

        if ((!$silent) and (count($errors_arr) > 0)) {
            AfwSession::pushError(implode("<br>", $errors_arr));
        }

        if ((!$silent) and (count($infos_arr) > 0)) {
            AfwSession::pushInformation(implode("<br>", $infos_arr));
        }

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }

    public static function bootstrapBlockedRequests($silent = false, $lang = "ar", $limit = "100")
    {
        $errors_arr = array();
        $infos_arr = array();

        /**
         * @var Request $requestItem
         * @var Request $reqItem
         */


        /* to be reviewed create many strange responses like this :
        الثلاثاء 29 سبتمبر 2026 المهمة الآلية غير حالة الطلب
               تم إرسال الطلب إلى مشرف خدمة العملاء من أجل توجيهه للجهة المختصة
        الثلاثاء 29 سبتمبر 2026 المهمة الآلية غير حالة الطلب
                لقد بدأ العمل على الطلب
        الثلاثاء 29 سبتمبر 2026 المهمة الآلية غير حالة الطلب
                تم إرسال الطلب إلى مشرف خدمة العملاء من أجل توجيهه للجهة المختصة
        الثلاثاء 29 سبتمبر 2026 المهمة الآلية غير حالة الطلب
                تم إرسال الطلب إلى مشرف خدمة العملاء من أجل توجيهه للجهة المختصة
        الثلاثاء 29 سبتمبر 2026 المهمة الآلية غير حالة الطلب
                لقد بدأ العمل على الطلب
        الثلاثاء 29 سبتمبر 2026 المهمة الآلية غير حالة الطلب
                تم إرسال الطلب إلى مشرف خدمة العملاء من أجل توجيهه للجهة المختصة
        الإربعاء 23 سبتمبر 2026 ---
                تم إرسال الطلب إلى مشرف خدمة العملاء من أجل توجيهه للجهة المختصة

        $before_3_months_hdate = AfwDateHelper::addHijriPeriodToHijriDate('', -3);
        $obj = new Request();
        $obj->where("employee_id > 0");
        $obj->where("status_date > '$before_3_months_hdate'");
        $obj->where("status_id not in (" . self::$REQUEST_STATUSES_FINISHED . ")");

        $requestList = $obj->loadMany($limit);

       
        foreach ($requestList as $requestItem) {
            list($err, $info) = $requestItem->updateRequestAsPerLastResponse($lang, true);

            if ($err) $errors_arr[] = $err;
            if ($info) $infos_arr[] = $info;
        }


        unset($requestList);
        $obj = new Request();
        $obj->where("employee_id > 0");
        $obj->select("status_id", self::$REQUEST_STATUS_SENT);

        $reqList = $obj->loadMany($limit);


        
        foreach ($reqList as $reqItem) {
            list($err, $info) = $reqItem->startRequest($lang, "bootstrapBlockedRequests");

            if ($err) $errors_arr[] = $err;
            if ($info) $infos_arr[] = $info;
        }

        $nb_errs = count($errors_arr);

        $infos_arr[] = "bootstrapped " . count($reqList) . " request(s) with $nb_errs error(s)";

        if ((!$silent) and (count($errors_arr) > 0)) {
            AfwSession::pushError(implode("<br>", $errors_arr));
        }

        if ((!$silent) and (count($infos_arr) > 0)) {
            AfwSession::pushInformation(implode("<br>", $infos_arr));
        }*/

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }

    public static function silentSetNewStatusForRespondedRequestsWithoutNewStatus($lang = "ar", $limit = "100")
    {
        return self::setNewStatusForRespondedRequestsWithoutNewStatus($silent = true, $lang, $limit);
    }

    public static function setNewStatusForRespondedRequestsWithoutNewStatus($silent = false, $lang = "ar", $limit = "100")
    {
        $obj = new Request();
        $obj->whereEqual("status_id", self::$REQUEST_STATUS_ONGOING);
        $obj->where("last_response_id > 0");

        $reqList = $obj->loadMany($limit);

        $errors_arr = array();
        $infos_arr = array();

        foreach ($reqList as $reqItem) {
            $lastResponseId = $reqItem->getVal("last_response_id");
            /**
             * @var Response $lastResponse
             */
            $lastResponse = $reqItem->het("last_response_id");
            if ($lastResponse) {
                $lastResponse->calcNewStatusNeeded();
                $lastResponse->commit();
                $newstatus = $lastResponse->showAttribute("new_status_id", null, true, $lang);
                $infos_arr[] = "الرد المسلسل ب $lastResponseId تم تعديل حالته الجديدة إلى $newstatus";
            } else $errors_arr[] = "الرد المسلسل ب $lastResponseId غير موجود";
        }

        $nb_errs = count($errors_arr);

        $infos_arr[] = "NewStatus-ed " . count($reqList) . " request(s) with $nb_errs error(s)";

        if ((!$silent) and (count($errors_arr) > 0)) {
            AfwSession::pushError(implode("<br>", $errors_arr));
        }

        if ((!$silent) and (count($infos_arr) > 0)) {
            AfwSession::pushInformation(implode("<br>", $infos_arr));
        }

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }



    public static function archiveOldRequests($silent = false, $lang = "ar", $limit = "200", $jobContext = null)
    {
        $obj = new Request();

        // the archive operation should be at the end of the period of performance report
        // for coeherence of reports when he click on late or ongoing requests should see same number        
        $perf_stats_days = self::getGlobalCRMCenter()->getVal("perf_stats_days");
        $old_request_date = AfwDateHelper::shiftHijriDate("", -$perf_stats_days);
        $finished_or_ongoing = explode(",", self::$REQUEST_STATUSES_FINISHED);
        if (false) {
            $finished_or_ongoing[] = self::$REQUEST_STATUS_ONGOING;
            $finished_or_ongoing[] = self::$REQUEST_STATUS_ASSIGNED;
            $finished_or_ongoing[] = self::$REQUEST_STATUS_MISSED_INFO;
            $finished_or_ongoing[] = self::$REQUEST_STATUS_MISSED_FILES;
        }
        $obj->selectNotIn("status_id", $finished_or_ongoing);
        $obj->where("request_date <= '$old_request_date'");

        $reqList = $obj->loadMany($limit, "request_date asc");

        $errors_arr = array();
        $infos_arr = array();

        $total = count($reqList);
        $doing = 0;

        foreach ($reqList as $reqId => $reqItem) {
            $doing++;
            if ($jobContext) UfwBatch::print_comment("----------------------- JOB archiveOldRequests Context : " . $jobContext . " For Request ID = $reqId ($doing / $total) -----------------------");
            list($err, $info) = $reqItem->archiveRequest($lang, "archiveOldRequests");

            if ($err) $errors_arr[] = $err;
            if ($info) $infos_arr[] = $info;
        }

        $nb_errs = count($errors_arr);

        $infos_arr[] = "closed " . count($reqList) . " request(s) with $nb_errs error(s)";

        if ((!$silent) and (count($errors_arr) > 0)) {
            AfwSession::pushError(implode("<br>", $errors_arr));
        }

        if ((!$silent) and (count($infos_arr) > 0)) {
            AfwSession::pushInformation(implode("<br>", $infos_arr));
        }

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }


    public static function closeOldDoneRequests($silent = false, $lang = "ar", $limit = "1000", $log_details = false)
    {
        $obj = new Request();

        // we consider old 3 days after status become done 
        $old_status_date = AfwDateHelper::shiftHijriDate("", -3);

        $obj->select("status_id", self::$REQUEST_STATUS_DONE);
        $obj->where("status_date <= '$old_status_date'");

        $reqList = $obj->loadMany($limit);

        $errors_arr = array();
        $infos_arr = array();
        $warning_arr = array();

        foreach ($reqList as $reqId => $reqItem) {
            try {
                list($err, $info) = $reqItem->closeRequest($lang, $caller = "closeOldDoneRequests");
                if ($err) $errors_arr[] = $err;
                if ($info and $log_details) $infos_arr[] = $info;
            } catch (Exception $e) {
                $err = "Exception caught for request (Id=$reqId) : " . $e->getMessage();
            }
        }

        $nb_errs = count($errors_arr);

        $warning_arr[] = "closed " . count($reqList) . " request(s) with $nb_errs error(s)";

        if ((!$silent) and (count($errors_arr) > 0)) {
            AfwSession::pushError(implode("<br>", $errors_arr));
        }

        if ((!$silent) and (count($infos_arr) > 0)) {
            AfwSession::pushInformation(implode("<br>", $infos_arr));
        }

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr, $warning_arr);
    }

    public static function silentAssignInvestigatorForNonAssigned($lang = "ar", $limit = "200")
    {
        return self::assignInvestigatorForNonAssigned($silent = true, $lang, $limit);
    }

    public static function assignInvestigatorForNonAssigned($silent = false, $lang = "ar", $limit = "200")
    {
        $server_db_prefix = AfwSession::currentDBPrefix();
        $obj = new Request();

        $obj->setForce("orgunit_id", 0);
        $obj->setForce("status_comment", "assignInvestigatorForNonAssigned-doing-reset");
        $obj->where("(me.orgunit_id not in (select orgunit_id from " . $server_db_prefix . "crm.crm_employee ce where ce.active='Y') or me.orgunit_id is null) and status_id not in (" . self::$REQUEST_STATUSES_FINISHED . ")");
        $obj->update(false);


        $obj->setForce("employee_id", 0);
        $obj->setForce("status_comment", "assignInvestigatorForNonAssigned-doing-reset");
        $obj->where("me.orgunit_id > 0 and ((me.employee_id > 0 and me.employee_id not in (select employee_id from " . $server_db_prefix . "crm.crm_employee ce where ce.orgunit_id = me.orgunit_id and ce.investigator='Y' and ce.active='Y')) or me.employee_id is null) and status_id not in (" . self::$REQUEST_STATUSES_FINISHED . ")");
        $obj->update(false);


        $obj->where("employee_id=0 and orgunit_id > 0 and status_id in (2,4,201)");

        $reqList = $obj->loadMany($limit);

        $errors_arr = array();
        $infos_arr = array();

        /**
         * @var Request $reqItem
         */

        foreach ($reqList as $reqItem) {
            list($err, $info) = $reqItem->assignBestAvailableInvestigator($lang, $pbm = true);

            if ($err) $errors_arr[] = $err;
            if ($info) $infos_arr[] = $info;
        }

        $nb_errs = count($errors_arr);

        $infos_arr[] = "assign done for " . count($reqList) . " request(s) with $nb_errs error(s)";

        if ((!$silent) and (count($errors_arr) > 0)) {
            AfwSession::pushError(implode("<br>", $errors_arr));
        }

        if ((!$silent) and (count($infos_arr) > 0)) {
            AfwSession::pushInformation(implode("<br>", $infos_arr));
        }

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }


    public static function assignSupervisorForNonAssigned($reset = false, $silent = false, $lang = "ar", $limit = "", $jobContext = null)
    {
        UfwQueryAnalyzer::startProcessLourdMode();
        $errors_arr = array();
        $infos_arr = array();
        $tech_arr = array();
        $warn_arr = array();
        $nb_errs = 0;
        $nb_done = 0;

        $obj = new Request();
        if ($jobContext) UfwBatch::print_comment("----------------------- JOB Context : " . $jobContext . " -----------------------");
        if ($reset) {
            $obj->setForce("supervisor_id", 0);
            $obj->setForce("status_comment", "assignSupervisorForNonAssigned-with-reset");
            $obj->where("(orgunit_id = " . self::$CRM_CENTER_ID . " and status_id in (" . self::$REQUEST_STATUSES_ONGOING_INVESTIGATOR . ")) or status_id in (" . self::$REQUEST_STATUSES_ONGOING_SUPERVISOR . ")"); //  or (supervisor_id = 1917 and employee_id = 1791) //  or (orgunit_id = " . self::$CRM_CENTER_ID . ")
            $nb_rows_rest = $obj->update(false);
            $warn_arr[] = "we have resetted $nb_rows_rest supervisor assignment(s)";
        } elseif ($jobContext) UfwBatch::print_error("$jobContext >> assignSupervisorForNonAssigned->reset should be true for the moment");

        $silent = false;

        $obj->select("supervisor_id", 0);
        $obj->where("(orgunit_id = " . self::$CRM_CENTER_ID . " and status_id in (" . self::$REQUEST_STATUSES_ONGOING_INVESTIGATOR . ")) or status_id in (" . self::$REQUEST_STATUSES_ONGOING_SUPERVISOR . ")");

        $reqList = $obj->loadMany($limit);
        $total = count($reqList);
        $doing = 0;
        foreach ($reqList as $reqId => $reqItem) {
            /**
             * @var Request $reqItem
             */
            $doing++;
            if ($jobContext) UfwBatch::print_comment("----------------------- JOB Context : " . $jobContext . " assignBestAvailableSupervisor For Request ID = $reqId ($doing / $total) -----------------------");
            list($err, $info) = $reqItem->assignBestAvailableSupervisor($lang, $pbm = true, $commit = true, $re_distribution = false);

            if ($err) {
                $tech_arr[] = "Error : " . $err;
                $nb_errs++;
                if ($jobContext) UfwBatch::print_error(">> $jobContext >> Error : .$err");
            } else $nb_done++;
            if ($info) {
                if (count($infos_arr) < 50) $infos_arr[] = $info;
                else $tech_arr[] = $info;
            }
        }



        $infos_arr[] = "doing : $doing  , done : $nb_done , errors : $nb_errs";

        /* strange why do this the FW do it automatically
        if ((!$silent) and (count($errors_arr) > 0)) {
            AfwSession::pushError(implode("<br>", $errors_arr));
        }

        if ((!$silent) and (count($infos_arr) > 0)) {
            AfwSession::pushInformation(implode("<br>", $infos_arr));
        }*/

        UfwQueryAnalyzer::stopProcessLourdMode();

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr, $warn_arr, "<br>\n", $tech_arr);
    }

    public function assignAnotherAvailableSupervisor($lang = "ar")
    {
        return $this->assignBestAvailableSupervisor($lang, $pbm = true, $commit = true, $re_distribution = false, $forceChangeCurrentSupervisor = true);
    }

    public function assignBestAvailableSupervisor($lang = "ar", $pbm = true, $commit = true, $re_distribution = false, $forceChangeCurrentSupervisor = false)
    {

        // find the best available supervisor
        if ($forceChangeCurrentSupervisor) $this_supervisor_id = $this->getVal("supervisor_id");
        else $this_supervisor_id = 0;
        list($best_supervisor_id, $crmEmpl, $allList, $stats) = CrmEmployee::getBestAvailableSupervisor($this_supervisor_id, $re_distribution, CrmOrgunit::$MAIN_CUSTOMER_SERVICE_DEPARTMENT_ID);
        $crmRes = array("best" => $best_supervisor_id, "res" => $crmEmpl, 'all' => $allList);
        // AfwRunHelper::safeDie("CrmEmployee::get BestAvailableSupervisor() returned object : ", "", true, $crmRes);

        /**
         * @var CrmEmployee $crmEmplObj
         * 
         */
        $crmEmplObj = $crmEmpl["obj"];

        // assign this Request to this supervisor
        $emplObj = null;
        if ($crmEmplObj) {
            $crmEmplObj->assignMeAsRequestSupervisor($this, $commit);
            $emplObj = $crmEmplObj->hetEmployee();
        }
        // else AfwRunHelper::safeDie("CrmEmployee::get BestAvailableSupervisor() returned object : ", "", true, $crmRes);

        if ($pbm) {
            if ($emplObj) return array("", $this->tm("request has beeen assigned to ") . $emplObj->getDisplay($lang) . " all=" . var_export($stats, true) . " => best best_supervisor_id=$best_supervisor_id ");
            else return array($this->tm("no more available supervisors in the system"), "");
        }

        return $emplObj;
    }


    public function assignBestAvailableInvestigator($lang = "ar", $pbm = true)
    {

        // find the best available supervisor
        $orgunit_id = $this->getVal("orgunit_id");
        list($best_investigator_id, $crmEmpl, $allList) = CrmEmployee::getBestAvailableInvestigator($orgunit_id, $except_inv_id = $this->getVal("employee_id"));
        $crmRes = array("best" => $best_investigator_id, "res" => $crmEmpl, 'all' => $allList);
        // die("<pre>CrmEmployee::assignBestAvailableInvestigator() returned object : ". var_export($crmRes, true)."</pre>");

        $crmEmplObj = $crmEmpl["obj"];

        // assign this Request to this supervisor
        $emplObj = null;
        if ($crmEmplObj) {
            $crmEmplObj->assignMeAsRequestInvestigator($this, $lang);
            $emplObj = $crmEmplObj->hetEmployee();
        }
        // else die("<pre>CrmEmployee::assignBestAvailableInvestigator() returned object : ". var_export($crmRes, true)."</pre>");

        if ($pbm) {
            if ($emplObj) return array("", $this->tm("request has beeen assigned to ") . $emplObj->getDisplay($lang));
            else return array($this->tm("no more available investigators in the system") . " ORG-ID = $orgunit_id", "");
        }

        return $emplObj;
    }


    public function assignAuthenticatedUserAsInvestigator($lang = "ar")
    {
        $objme = AfwSession::getUserConnected();

        $authenticated_employee_id = ($objme) ? $objme->getEmployeeId() : 0;

        $crmEmplObj = CrmEmployee::findCrmEmployee($authenticated_employee_id);

        $emplObj = null;
        if ($crmEmplObj) {
            $crmEmplObj->assignMeAsRequestInvestigator($this, $lang);
            $emplObj = $crmEmplObj->hetEmployee();
        }
        // else die("<pre>CrmEmployee::assignBestAvailableInvestigator() returned object : ". var_export($crmRes, true)."</pre>");

        return $emplObj;
    }


    public function getInvestigators()
    {
        if (!$this->getVal("orgunit_id")) return array();
        return CrmEmployee::getInvestigatorList($this->getVal("orgunit_id"), 0); // $this->getVal("employee_id")
    }


    protected function afwCall($name, $arguments)
    {
        if (substr($name, 0, 13) == "assignRequest") {
            $employeeId = intval(substr($name, 13));
            return $this->assignRequest($employeeId, $arguments[0], "Y", "assignRequest For eid=$employeeId");
        }

        return false;
        // the above return should be keeped if not treated
    }

    public function isEsayAttribute($attribute)
    {
        $my_attribs = ["xxx", "yyyy"];
        if (in_array($attribute,  $my_attribs)) return false;
        else  return true;
    }

    public static function inboxDailyCapacityForMe()
    {
        $objme = AfwSession::getUserConnected();
        if ($objme and $objme->isAdmin()) {
            $employee_id = 0;
        } else {
            $employee_id = $objme ? $objme->getEmployeeId() : 0;
        }

        if (!$employee_id) return 0;

        $crmEmplObj = CrmEmployee::findCrmEmployee($employee_id);

        if (!$crmEmplObj) return 0;

        $requests_nb = $crmEmplObj->getVal("requests_nb");

        return $requests_nb ? $requests_nb : 15;
    }

    public static function inboxCountForMe()
    {
        $objme = AfwSession::getUserConnected();
        if ($objme and $objme->isAdmin()) {
            $employee_id = 0;
        } else {
            $employee_id = $objme ? $objme->getEmployeeId() : 0;
        }

        if (!$employee_id) return 0;

        return self::inboxCountFor($employee_id);
    }

    public static function inboxCountFor($employee_id)
    {
        $obj = new Request();
        $obj->where("(employee_id = $employee_id and status_id in (" . Request::$REQUEST_STATUSES_ONGOING_INVESTIGATOR . ")) 
                         or (supervisor_id = $employee_id and status_id in (" . Request::$REQUEST_STATUSES_ONGOING_SUPERVISOR . "))");
        return $obj->count();
    }

    public function isLourde()
    {
        return true;
    }



    public function iamTheSuperAdmin()
    {
        return CrmObject::userIsSuperAdmin();
    }



    public function calcUl_cl_files()
    {
        $pfiles_arr = $this->getFiles();
        if (count($pfiles_arr) == 0) return "";
        $html = "<ul class=\"smooth-dots\">";
        foreach ($pfiles_arr as $pfileObj) {
            if ($pfileObj) {
                $p_title = AfwStringHelper::truncateArabicJomla($pfileObj->getVal("description"), 30);
                $fileObj = $pfileObj->hetFile();
                if ($fileObj) {
                    $a_li = $fileObj->getFormuleResult("download_light");
                    $a_li = str_replace('[title]', $p_title, $a_li);
                    $html .= "<li class='smooth-active'>$a_li $p_title</li>";
                }
            }
        }

        $link2_title = $this->getVal("link2_title");
        $link2 = $this->getVal("link2");
        $link1_title = $this->getVal("link1_title");
        $link1 = $this->getVal("link1");

        if ($link1) $html .= "<li class='smooth-active'>" . str_replace('[title]', $link1_title, AfwHtmlHelper::getLightDownloadUrl($link1, "link")) . "</li>";
        if ($link2) $html .= "<li class='smooth-active'>" . str_replace('[title]', $link2_title, AfwHtmlHelper::getLightDownloadUrl($link2, "link")) . "</li>";

        $html .= "</ul>";
        return $html;
    }

    /**
     * return the sql condition to get the inbox of the user with this role and this employee_id
     * @param string $role : "supervisor" or "investigator"
     * @param int $employee_id
     */

    public static function inboxSqlCond($role, $employee_id, $prefix = "me.")
    {
        if ($role == "supervisor")   return $prefix . "supervisor_id='$employee_id' and " . $prefix . "status_id in (" . self::$REQUEST_STATUSES_ONGOING_SUPERVISOR . ")";
        if ($role == "investigator") return $prefix . "employee_id='$employee_id' and " . $prefix . "status_id in (" . self::$REQUEST_STATUSES_ONGOING_INVESTIGATOR . ") ";
        throw new AfwRuntimeException("inboxSqlCond : case not implemented : role=$role, employee$employee_id");
    }

    public function maxRecordsUmsCheck()
    {
        return 0;
    }


    public function calcChez_supervisor($what = "value")
    {
        $status_reel_id = intval($this->getVal("status_id"));
        if ($status_reel_id == self::$REQUEST_STATUS_SENT) $return = 1;
        elseif ($status_reel_id == self::$REQUEST_STATUS_REDIRECT) $return = 1;
        elseif ($status_reel_id == self::$REQUEST_STATUS_RESPONSE_UNDER_REVISION) $return = 1;
        else $return = 0;
        return ($what == "value") ? $return : AfwFormatHelper::getEnumVal($this, "chez_supervisor", $return);
    }

    public function calcChez_customer($what = "value")
    {
        $status_reel_id = intval($this->getVal("status_id"));
        if ($status_reel_id == self::$REQUEST_STATUS_DRAFT) $return = 1;
        elseif ($status_reel_id == self::$REQUEST_STATUS_MISSED_INFO) $return = 1;
        elseif ($status_reel_id == self::$REQUEST_STATUS_MISSED_FILES) $return = 1;
        else $return = 0;

        return ($what == "value") ? $return : AfwFormatHelper::getEnumVal($this, "chez_customer", $return);
    }

    public function calcChez_investigator($what = "value")
    {
        $status_reel_id = intval($this->getVal("status_id"));
        if ($status_reel_id == self::$REQUEST_STATUS_ASSIGNED) $return = 1;
        elseif ($status_reel_id == self::$REQUEST_STATUS_ONGOING) $return = 1;
        else $return = 0;

        // if(($what=="value")) throw new AfwRuntimeException("calcChez_investigator : what=$what strange");

        $return_final = ($what == "value") ? $return : AfwFormatHelper::getEnumVal($this, "chez_investigator", $return);
        // return "what=$what return_final = $return_final (return = $return)";
        return $return_final;
    }

    public function calcChez_archive($what = "value")
    {
        $status_reel_id = intval($this->getVal("status_id"));
        if ($status_reel_id == self::$REQUEST_STATUS_DONE) $return = 1;
        elseif ($status_reel_id == self::$REQUEST_STATUS_CANCELED) $return = 1;
        elseif ($status_reel_id == self::$REQUEST_STATUS_CLOSED) $return = 1;
        elseif ($status_reel_id == self::$REQUEST_STATUS_REJECTED) $return = 1;
        elseif ($status_reel_id == self::$REQUEST_STATUS_IGNORED) $return = 1;
        else $return = 0;

        return ($what == "value") ? $return : AfwFormatHelper::getEnumVal($this, "chez_archive", $return);
    }

    protected function beforeSetAttribute($attribute, $newvalue)
    {
        $oldvalue = $this->getVal($attribute);

        if ($attribute == "employee_id") {
            if ($oldvalue and (!$newvalue)) {
                echo "before set attribute $attribute from '$oldvalue' to '$newvalue'";
                return false;
            }
        }

        return true;
    }

    public static function styleBar($code, $value)
    {
        if ($value < 2)   return "color:#B5E61D; fill-opacity: 0.2;  stroke-width: 0";
        if ($value < 2.7) return "color:#22B14C; fill-opacity: 0.2;  stroke-width: 0";
        if ($value < 3.4) return "color:#008000; fill-opacity: 0.2;  stroke-width: 0";
        if ($value < 4)   return "color:#0000FF; fill-opacity: 0.2;  stroke-width: 0";
        if ($value < 5)   return "color:#B66B3A; fill-opacity: 0.2;  stroke-width: 0";
        if ($value < 6)   return "color:#B66B3A; fill-opacity: 0.2;  stroke-width: 0";
        if ($value < 7)   return "color:#FFA500; fill-opacity: 0.2;  stroke-width: 0";
        if ($value < 8)   return "color:#E85C00; fill-opacity: 0.2;  stroke-width: 0";
        return "color:red; fill-opacity: 0.2;  stroke-width: 0";
    }



    /*
        public function instanciated($numInstance)
        {
            //_back_ trace()
            if($numInstance>400)
            {
              AfwRunHelper::lightSafeDie("trop dinstances $numInstance", $this);
            }
            return true;
        }*/



    public function shouldBeCalculatedField($attribute)
    {
        if ($attribute == "mobile") return true;
        if ($attribute == "email") return true;
        return false;
    }

    public function myShortNameToAttributeName($attribute)
    {
        if ($attribute == "type") return "request_type_id";
        if ($attribute == "region") return "region_id";
        if ($attribute == "customer") return "customer_id";
        if ($attribute == "priority") return "request_priority";
        if ($attribute == "category") return "service_category_id";
        if ($attribute == "servic") return "service_id";
        if ($attribute == "files") return "requestFileList";
        if ($attribute == "supervisor") return "supervisor_id";
        if ($attribute == "orgunit") return "orgunit_id";
        if ($attribute == "employee") return "man";
        if ($attribute == "status") return "status_id";
        if ($attribute == "sent") return "survey_sent";
        if ($attribute == "opened") return "survey_opened";
        if ($attribute == "responses") return "responseList";
        if ($attribute == "extresponses") return "doneResponseList";
        return $attribute;
    }


    public function responsibleType()
    {
        return $this->calcMan("value", true);
    }

    public static function list_of_status_action_enum()
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        return self::status_action()[$lang];
    }

    public static function status_action_by_code($code)
    {
        $codesArr = self::status_action()["code"];
        foreach ($codesArr as $id => $codeItem) {
            if ($codeItem == $code) return $id;
        }

        return 0;
    }

    public static function status_action()
    {
        $arr_list_of_status_action = array();







        $arr_list_of_status_action["en"][1] = "remove last response";
        $arr_list_of_status_action["ar"][1] = "حذف آخر رد";
        $arr_list_of_status_action["code"][1] = "removeLastResponse";

        $arr_list_of_status_action["en"][2] = "Request send";
        $arr_list_of_status_action["ar"][2] = "إرسال الطلب";
        $arr_list_of_status_action["code"][2] = "sendRequest";

        $arr_list_of_status_action["en"][3] = "Request reset";
        $arr_list_of_status_action["ar"][3] = "تصفير الطلب";
        $arr_list_of_status_action["code"][3] = "resetRequestNew";

        $arr_list_of_status_action["en"][4] = "assign Request";
        $arr_list_of_status_action["ar"][4] = "اسناد الطلب";
        $arr_list_of_status_action["code"][4] = "assignRequest";

        $arr_list_of_status_action["en"][5] = "unAssign Request";
        $arr_list_of_status_action["ar"][5] = "الغاء اسناد الطلب";
        $arr_list_of_status_action["code"][5] = "unAssignRequest";

        $arr_list_of_status_action["en"][6] = "redirect Request";
        $arr_list_of_status_action["ar"][6] = "إعادة تحويل الطلب";
        $arr_list_of_status_action["code"][6] = "redirectRequest";

        $arr_list_of_status_action["en"][7] = "return Request To Investigator";
        $arr_list_of_status_action["ar"][7] = "إعادة الطلب للمنسق";
        $arr_list_of_status_action["code"][7] = "returnRequestToInvestigator";

        $arr_list_of_status_action["en"][8] = "start Request";
        $arr_list_of_status_action["ar"][8] = "بدأ العمل على الطلب";
        $arr_list_of_status_action["code"][8] = "startRequest";

        $arr_list_of_status_action["en"][9] = "done Request";
        $arr_list_of_status_action["ar"][9] = "تم الرد على العميل";
        $arr_list_of_status_action["code"][9] = "doneRequest";

        $arr_list_of_status_action["en"][10] = "cancel Request";
        $arr_list_of_status_action["ar"][10] = "العميل ألغى الطلب";
        $arr_list_of_status_action["code"][10] = "cancelRequest";

        $arr_list_of_status_action["en"][11] = "unClose Request";
        $arr_list_of_status_action["ar"][11] = "الغاء غلق الطلب";
        $arr_list_of_status_action["code"][11] = "unCloseRequest";

        $arr_list_of_status_action["en"][12] = "close Request";
        $arr_list_of_status_action["ar"][12] = "تم غلق الطلب";
        $arr_list_of_status_action["code"][12] = "closeRequest";

        $arr_list_of_status_action["en"][13] = "reject Request";
        $arr_list_of_status_action["ar"][13] = "تم رفض الطلب";
        $arr_list_of_status_action["code"][13] = "rejectRequest";

        $arr_list_of_status_action["en"][14] = "files Uploaded";
        $arr_list_of_status_action["ar"][14] = "تم رفع المرفقات";
        $arr_list_of_status_action["code"][14] = "filesUploaded";

        $arr_list_of_status_action["en"][15] = "data Completed";
        $arr_list_of_status_action["ar"][15] = "تم استكمال البيانات";
        $arr_list_of_status_action["code"][15] = "dataCompleted";

        $arr_list_of_status_action["en"][16] = "response Created Status Updated";
        $arr_list_of_status_action["ar"][16] = "تمت كتابة رد مع تغيير الحالة";
        $arr_list_of_status_action["code"][16] = "responseCreatedStatusUpdated";

        $arr_list_of_status_action["en"][17] = "request archived";
        $arr_list_of_status_action["ar"][17] = "تمت أرشفة الطلب";
        $arr_list_of_status_action["code"][17] = "archiveRequest";

        $arr_list_of_status_action["en"][18] = "customer responded";
        $arr_list_of_status_action["ar"][18] = "تم الرد من قبل العميل";
        $arr_list_of_status_action["code"][18] = "customerResponded";

        $arr_list_of_status_action["en"][19] = "response approved by supervisor";
        $arr_list_of_status_action["ar"][19] = "تمت اعتماد الرد من قبل المشرف";
        $arr_list_of_status_action["code"][19] = "responseApprovedBySupervisor";




        return $arr_list_of_status_action;
    }

    public function getAttributeLabel($attribute, $lang = 'ar', $short = false, $AIT = true)
    {
        if ($attribute == "ref_num") {
            // $customerTypeObj = $this->hetType();
            if (!$lang) $lang = "ar";
            $custTypeLogic = AfwSession::config("cust_type_logic", []);
            // $customerTypeId = $customerTypeObj->id;            
            $customerTypeId = $this->getVal("customer_type_id");
            $return = $custTypeLogic[$customerTypeId]["ref_num"]["title_$lang"];
            // $customerType is no more object
            // if (!$return and $customerTypeObj) $return = $customerTypeObj->getVal("ref_$lang");
            if (!$return) $return = "<!-- unnkown ref_num label for customer type $customerTypeId for lang $lang -->";

            return $return;
        }


        if ($attribute == "org_name") {
            // $customerTypeObj = $this->hetType();
            if (!$lang) $lang = "ar";
            $custTypeLogic = AfwSession::config("cust_type_logic", []);
            // $customerTypeId = $customerTypeObj->id;
            $customerTypeId = $this->getVal("customer_type_id");
            $return = $custTypeLogic[$customerTypeId]["org_name"]["title_$lang"];
            // $customerType is no more object
            // if (!$return and $customerTypeObj) $return = $customerTypeObj->getVal("org_name_$lang");
            if (!$return) $return = "<!-- unknown org_name label for customer type $customerTypeId for lang $lang -->";

            return $return;
        }

        $return = AfwLanguageHelper::getAttributeTranslation($this, $attribute, $lang, $short);

        if(($lang=="ar") and ($attribute != "request_type_id") and (AfwStringHelper::stringEndsWith($return, "الطلب"))) {
            $request_type_decoded = $this->decode("request_type_id","",false,$lang);
            $request_type_decoded_arr = explode(" ", $request_type_decoded);
            if(count($request_type_decoded_arr)>1) {
                $request_type_decoded = $request_type_decoded_arr[0];
            }
            if($request_type_decoded) {
                $request_type_decoded =  "الــ" . $request_type_decoded;
                $return = str_replace("الطلب", $request_type_decoded, $return);
            }
        }


        return $return;
    }

    public function calcRequest_html($what = "value")
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $request_late = $this->calc("request_late");
        if ($request_late >= 2) $request_late_color = "red";
        elseif ($request_late >= 1) $request_late_color = "orange";
        else $request_late_color = "good";
        $request_typeObj = $this->het("request_type_id");
        if ($request_typeObj) $request_type_code = $request_typeObj->getVal("lookup_code");
        else $request_type_code = "unknown";
        $status_id = $this->getVal("status_id");
        $request_title = $this->getVal("request_title");

        $request_entity = $this->getVal("request_entity");
        $request_entity_title = $this->getAttributeLabel("request_entity", $lang, true);

        $request_period = $this->getVal("request_period");
        $request_period_title = $this->getAttributeLabel("request_period", $lang, true);

        $intitled = $this->getAttributeLabel("intitled", $lang);
        $request_text = $this->getVal("request_text");
        $request_text = str_replace("\n", "<br>", $request_text);
        $request_type = $this->showAttribute("request_type_id", null, true, $lang);
        $request_status = $this->showAttribute("status_id", null, true, $lang);
        $request_status_title = $this->getAttributeLabel("status_id", $lang);
        $pb_resolved = $this->sureIs("pb_resolved");
        $resolved_class = $pb_resolved ? "resolved" : "waiting";
        $isClosed = $this->isClosed();
        $this_id = $this->id;
        $status_class = $isClosed ? "closed" : "opened";

        if (CrmEmployee::daysNumberWithCrmOfAuthenticatedUser() < 90) {
            $help = $this->tm("The appearance of the [Top Secret] symbol means that the customer does not want their order information to be shared with anyone unrelated due to the sensitivity of the matter. Depending on whether the situation is secure or not, and whether there are people around you who should not see this information, click the eye icon to show or hide the order text.", $lang);
            $help_html = "<p class='help p-helper'>$help</p>";
        } else {
            $help_html = "";
        }




        $confidential_class = $this->sureIs("confidential") ? "confidential" : "non-confidential";
        $confidential_button = $this->sureIs("confidential") ? "<p id='confidentialbtn-$this_id' name='confidentialbtn_$this_id' class='confidential-button $confidential_class'>&nbsp;</p>$help_html" : "";

        $html = "<div id='div-request-body-$this_id' class='security $confidential_class'>";
        $html .= "<div class='request-desc $request_late_color'>";
        $html .= "<h3 class='request-type $request_type_code'>$request_type $intitled</h3>";

        $html .= "<h1 class='request-title ST$status_id $status_class'>$request_title</h1>";
        $html .= "<h2 class='request-text $status_class'>$request_text</h2>";

        if ($request_type_code == "balagh") {
            $html .= "<h3 class='request-entity'>$request_entity_title : $request_entity</h3>";
            $html .= "<h3 class='request-period'>$request_period_title : $request_period</h3>";
        }


        $html .= "<p class='request-status $status_class $resolved_class'>$request_status_title : $request_status</p>";
        $html_rti = "";
        $respObj = $this->getLastResponse();
        if ($respObj and $respObj->isReturnToInvestigator()) {
            $response_returned = $respObj->getVal("response_text");
            $intro = $respObj->tm("The supervisor has returnted the request to you with this comment");
            $html_rti .= "<div class='request-desc red'>";
            $html_rti .= "<p class='request-status returned opened waiting'>$intro : $response_returned</p>";
            $html_rti .= "</div>";
        }

        $html .= $html_rti;
        $html .= "</div>";
        $html .= "</div>";
        $html .= $confidential_button;


        return $html;
    }


    public function rowCategoryAttribute($mode = "retrieve")
    {

        if (($mode == "retrieve") or ($this->calcRequest_late() > 0)) {
            return "request_late:FORMULA";
        } else {
            return "status_action_enum";
        }
    }


    public function colorOf($attribute, $attribute_value)
    {
        if ($attribute == "who_enum") {
            if ($attribute_value == 1) return "black";
            if ($attribute_value == 2) return "green";
            if ($attribute_value == 3) return "silver";
            if ($attribute_value == 4) return "gold";
        }

        return "black";
    }

    public function statsColCategory($col, $stats_code)
    {
        if (($stats_code == 'gs006') or ($stats_code == 'gs005')) {
            if (AfwStringHelper::stringStartsWith($col, "cross_col_")) {
                $status_id = substr($col, 10);
                $color = RequestStatus::colorOfStatus($status_id);
                return "stats_cross_col stats_$color";
            } else return 'stats_cross_row';
        }
        return parent::statsColCategory($col, $stats_code);
    }


    public function isMine()
    {
        $objme = AfwSession::getUserConnected();

        if ($objme and $objme->isAdmin()) {
            return true;
        } else {
            $employee_id = $objme ? $objme->getEmployeeId() : 0;
            return ($employee_id and (($employee_id == $this->getVal("employee_id")) or ($employee_id == $this->getVal("supervisor_id"))));
        }
    }

    public function updateHoursInvestigatorWork($lang = 'ar', $commit = true, $pbm = true)
    {
        if (false and $this->dataAuditIsSufficient()) {
            // if we have sufficient audit data we can calculate the hours of work of the investigator 
            // on this request by calculating sum of periods where the request was in "assigned" or "ongoing" 
            // status and assigned to the investigator (employee_id > 0) 
            // and not compute "(redirected", "data to complete", "files to upload" and similar statuses         

            // $diffH = $this->calculateHoursInvestigatorWorkFromAUDIT();
        } elseif (true) {
            $diffH = $this->totalWorkPeriodInHours();
        } else {
            throw new AfwRuntimeException("updateHoursInvestigatorWork : case not implemented");
        }
        $this->set("hours_investigator_work", $diffH);
        if ($commit) $this->commit();

        if ($pbm) {
            $report = $this->totalWorkPeriodInHours(true, true);
            return ["", $this->tm("hours of work of the investigator has been updated to") . " : $diffH hours, report : $report"];
        }
        return $diffH;
    }

    public function calcEstimatedHoursReport($what = "value")
    {
        return $this->totalWorkPeriodInDays(true, true);
    }

    /*
    @todo may be
    تحتاج إعادة نظر وأن تعتمد على جدول مستقبلي
    request_assignment_history
    يكون هذا الجدول أدق من الاعتماد على الأجوبة التي ليس فيها اعتبار من المكلف بالعمل على الطلب
    في كل دقيقة من تاريخ الطلب الى الوقت الحالي

    public function estimateHoursInvestigatorWorkFromResponses($returnReport = false)
    {
        $report_arr = [];
        $struct = $this->getMyDbStructure('structure', 'responseList');
        $struct['ORDER_BY'] = 'request_id, response_date asc, response_time asc';
        $responseList = AfwFormatHelper::formatITEMS($this, "responseList", $struct, $this->getMyTable(), "", 100, false);
        $diffH = 0;
        // $lang = AfwLanguageHelper::getGlobalLanguage();
        $report_arr[] = "H = 0 at the beginning";
        $old_status_id = self::$REQUEST_STATUS_SENT;
        $old_status = RequestStatus::loadById($old_status_id)->getDisplay("en");
        $old_response_date = AfwDateHelper::hijriToGreg($this->getVal("request_date"));
        $old_response_time = $this->getVal("request_time");
        if (!$old_response_time) $old_response_time = "14:00:00"; // وسط الدوام
        /**
         * @var Response $responseObj
         *
        foreach ($responseList as $responseObj) {
            $new_status_id = $responseObj->getVal("new_status_id");
            if ($new_status_id > 0) $new_status = RequestStatus::loadById($new_status_id)->getDisplay("en"); //$responseObj->decode("new_status_id",'',false, "en");
            else $new_status = "empty";
            $response_date = AfwDateHelper::hijriToGreg($responseObj->getVal("response_date"));
            if (!$response_date) $response_date = $old_response_date;
            $response_time = $responseObj->getVal("response_time");
            if (!$response_time) $response_time = $old_response_time;

            // if the status is in ongoing investigator status we consider that the investigator is working on the request
            // $request_statuses_ongoing_investigator_arr = explode(",", self::$REQUEST_STATUSES_ONGOING_INVESTIGATOR);
            $request_statuses_waiting_customer_arr = explode(",", self::$REQUEST_STATUSES_WAITING_CUSTOMER);
            if (!in_array($old_status_id, $request_statuses_waiting_customer_arr)) {
                // so we start counting hours from this previous response until this response 
                // if we are at a response with ongoing investigator status and we have a last date it means that we are in a period of work of the investigator so we calculate the hours between the last date and the current response date and add it to the diffH                    
                $newDiff = AfwDateHelper::timeDiffInHours("$response_date $response_time", "$old_response_date $old_response_time", true);
                $diffH += $newDiff;
                $report_arr[] = "H += $newDiff [$old_response_date $old_response_time to $response_date $response_time] in status : $old_status => $new_status";
                // then we update the last date to be the current response date
            }
            $old_status_id = $new_status_id;
            $old_response_date = $response_date;
            $old_response_time = $response_time;
            $old_status = $new_status;
        }

        $report_arr[] = "  ---- about retard ----";
        $totalWorkPeriodInDays = $this->totalWorkPeriodInDays();
        $totalWorkPeriodInDaysReport = $this->totalWorkPeriodInDays(true, true);
        $maxResponsePeriod = $this->maxResponsePeriod();
        $return = $totalWorkPeriodInDays - $maxResponsePeriod;
        $report_arr[] = "totalWorkPeriodInDays Report:" . $totalWorkPeriodInDaysReport;
        $report_arr[] = "Retard: $return days (totalWorkPeriodInDays:$totalWorkPeriodInDays - maxResponsePeriod:$maxResponsePeriod)";

        if ($returnReport) {
            return implode("\n<br>", $report_arr);
        }
        return $diffH;
    }
    */

    /*
    public function calculateHoursInvestigatorWork($commit=true)
    {
            $status_date = $this->getVal("status_date");
            $status_time = $this->getVal("status_time");
            if(!$status_time) $status_time = "14:00:00";
            $request_date = $this->getVal("request_date");
            $request_time = $this->getVal("request_time");
            if(!$request_time) $request_time = "14:00:00";

            $status_gdate = AfwDateHelper::convertHijriToGreg($status_date);
            $request_gdate = AfwDateHelper::convertHijriToGreg($request_date);

            $diffH = AfwDateHelper::timeDiffInHours("$status_gdate $status_time", "$request_gdate $request_time", true);

            if($diffH<0) $diffH = 0;

            

            return $diffH;
    }*/


            

     public static function repareResponseDateWhenNeedRepare($limit = 1000, $forceAll = false)
    {
        $requestObj = new Request();
        if (!$forceAll) $requestObj->where("response_date is null or hours_investigator_work>240");
        
        $date_start = AfwDateHelper::shiftHijriDate("", -4*360); // 4 years ago
        $requestObj->where("request_date >= '$date_start'");
        $requestObj->where("status_id in (5,7)");
        
        
        $requestList = $requestObj->loadMany($limit, "request_date desc");
        $records = 0;
        $inf = "";
        /**
         * @var Request $requestItem
         */
        foreach ($requestList as $requestItem) {
            list($err, $inf, $war, $done) = $requestItem->repareResponseDate('ar');
            $records += $done;
        }

        return ["", "$records records repared : $inf"];
    }

    public static function calculateAllInvestigatorsTimeWorkWhenNoCalculated($limit = 1000, $forceAll = false)
    {
        $requestObj = new Request();
        if (!$forceAll) $requestObj->where("hours_investigator_work is null or hours_investigator_work <= 0");
        else {
            $date_start = AfwDateHelper::shiftHijriDate("", -360); // 360 days ago
            $requestObj->where("request_date >= '$date_start'");
            $limit = null;
        }
        $requestList = $requestObj->loadMany($limit, "request_date desc");
        $diffH = 0;
        $records = 0;
        /**
         * @var Request $requestItem
         */
        foreach ($requestList as $requestItem) {
            $diffH += $requestItem->updateHoursInvestigatorWork('ar', true, false);
            list($done, $request_date) = $requestItem->updateMyDOL('ar', true, false);
            $records += $done;
        }

        return ["", "$diffH hours calculated, $records records DOL updated (Done or Ongoing or Late)"];
    }

    public function getMyCode()
    {
        return $this->getVal("request_code");
    }

    public function estimatedTotalRows()
    {
        return 100000;
    }



    public function updateMyDOL($lang = 'ar', $commit = true, $pbm = true)
    {
        $this->setForce("is_done", $this->calcRequest_done());
        $this->setForce("is_ongoing", $this->calcRequest_ongoing());
        $this->setForce("is_late", $this->calcRequest_late());
        $rows_updated = 0;
        if ($commit) $rows_updated = $this->commit();
        if ($pbm) return ["", $rows_updated . " " . $this->tm("record has been updated", $lang) . " : is_done=" . $this->getVal("is_done") . ", is_ongoing=" . $this->getVal("is_ongoing") . ", is_late=" . $this->getVal("is_late")];
        return [$rows_updated, $this->getVal("request_date"), AfwDateHelper::convertHijriToGreg($this->getVal("request_date"))];
    }

    public static function updateDOL($lang = 'ar', $commit = true, $pbm = true, $limit = 5000)
    {
        $requestObj = new Request();
        $requestObj->where("is_done = 0 and is_ongoing = 0 and is_late = 0");
        $requestList = $requestObj->loadMany($limit, "request_date desc");
        $records = 0;
        /**
         * @var Request $requestItem
         */
        foreach ($requestList as $requestItem) {
            list($done, $requestDate, $requestGDate) = $requestItem->updateMyDOL($lang, $commit, false);
            $records += $done;
        }

        return ["", "$records records updated until date ($requestDate / $requestGDate)"];
    }

    public function takeDeleteAction($mode = 'search')
    {
        if($mode == 'search') return false;
        return true;
    }

    /**
     * @param string $icon
     * @param string $context
     */
    public function approveContextIcon($icon, $context) {
        if(($context=="edit") and ($icon=="../lib/images/pencil.png")) return ["../lib/images/review.png", 32, 32];
        return [$icon, 24, 24];
    }
}
