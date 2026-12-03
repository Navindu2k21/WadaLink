<?php
/**
 * WedaLink Admin Panel Configuration & State Store
 * Timezone: Asia/Colombo (SLST UTC +5:30)
 */
declare(strict_types=1);

// Ensure local session storage is available and writable
$sessionDir = __DIR__ . '/../sessions';
if (!is_dir($sessionDir)) {
    @mkdir($sessionDir, 0777, true);
}
if (is_dir($sessionDir) && is_writable($sessionDir)) {
    @session_save_path($sessionDir);
}

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

date_default_timezone_set('Asia/Colombo');

define('APP_NAME', 'WedaLink');
define('APP_TAGLINE', 'CONTROL CENTER');
define('APP_TIMEZONE', 'SLST (UTC +5:30)');
define('ADMIN_NAME', 'A.K.N.M. Alahakoon');
define('ADMIN_ROLE', 'System Admin');
define('ADMIN_INITIALS', 'AA');

// Initialize demo state in session so user interactions persist
if (!isset($_SESSION['wedalink_data_initialized'])) {
    $_SESSION['wedalink_stats'] = [
        'pending_approvals' => 5,
        'active_jobs' => 28,
        'active_equipment' => 14,
        'flagged_reviews' => 2,
    ];

    $_SESSION['wedalink_provinces'] = [
        'Western' => 19,
        'Central' => 6,
        'North Western' => 3,
    ];

    $_SESSION['wedalink_providers'] = [
        [
            'id' => 1,
            'initials' => 'KP',
            'initials_color' => 'blue',
            'name' => 'Kasun Perera',
            'nic' => '198923401928',
            'trade' => 'Electrician',
            'specialization' => 'Domestic wiring & 3-phase boards',
            'location' => 'Colombo 07',
            'city' => 'Colombo',
            'province' => 'Western Province',
            'phone' => '+94 77 123 4567',
            'experience' => '8 Years',
            'registered_day' => 'Today',
            'registered_time' => '09:30 AM',
            'nic_status' => 'Verified Doc',
            'nic_verified' => true,
            'police_clearance' => 'Approved',
            'status' => 'pending'
        ],
        [
            'id' => 2,
            'initials' => 'NF',
            'initials_color' => 'teal',
            'name' => 'Nimal Fernando',
            'nic' => '199219204910',
            'trade' => 'Plumber',
            'specialization' => 'High-pressure pipe fitting & pumps',
            'location' => 'Kandy Central',
            'city' => 'Kandy',
            'province' => 'Central Province',
            'phone' => '+94 71 890 1234',
            'experience' => '6 Years',
            'registered_day' => 'Today',
            'registered_time' => '08:15 AM',
            'nic_status' => 'Verified Doc',
            'nic_verified' => true,
            'police_clearance' => 'Approved',
            'status' => 'pending'
        ],
        [
            'id' => 3,
            'initials' => 'RJ',
            'initials_color' => 'cyan',
            'name' => 'Ruwan Jayasinghe',
            'nic' => '199581902844',
            'trade' => 'AC Technician',
            'specialization' => 'Inverter AC diagnostics & gas recharge',
            'location' => 'Kurunegala',
            'city' => 'Kurunegala',
            'province' => 'North Western',
            'phone' => '+94 76 543 2109',
            'experience' => '5 Years',
            'registered_day' => 'Yesterday',
            'registered_time' => '04:45 PM',
            'nic_status' => 'Police Clearance Pending',
            'nic_verified' => false,
            'police_clearance' => 'Pending',
            'status' => 'pending'
        ],
        [
            'id' => 4,
            'initials' => 'DB',
            'initials_color' => 'blue',
            'name' => 'Dinesh Bandara',
            'nic' => '198308101238',
            'trade' => 'Electrician',
            'specialization' => 'Generator sync & solar inverters',
            'location' => 'Gampaha',
            'city' => 'Gampaha',
            'province' => 'Western Province',
            'phone' => '+94 70 234 5678',
            'experience' => '10 Years',
            'registered_day' => 'Yesterday',
            'registered_time' => '01:20 PM',
            'nic_status' => 'Verified Doc',
            'nic_verified' => true,
            'police_clearance' => 'Approved',
            'status' => 'pending'
        ],
        [
            'id' => 5,
            'initials' => 'CS',
            'initials_color' => 'gray',
            'name' => 'Chaminda Silva',
            'nic' => '198811409212',
            'trade' => 'AC Technician',
            'specialization' => 'Commercial Chiller Repair',
            'location' => 'Negombo',
            'city' => 'Negombo',
            'province' => 'Western Province',
            'phone' => '+94 71 345 6789',
            'experience' => '7 Years',
            'registered_day' => '2 days ago',
            'registered_time' => '11:00 AM',
            'nic_status' => 'Verified Doc',
            'nic_verified' => true,
            'police_clearance' => 'Approved',
            'status' => 'approved'
        ],
        [
            'id' => 6,
            'initials' => 'SK',
            'initials_color' => 'slate',
            'name' => 'Sunil Karunaratne',
            'nic' => '197829481901',
            'trade' => 'Carpenter & Woodworker',
            'specialization' => 'Custom Teak Roofing & Joinery',
            'location' => 'Moratuwa',
            'city' => 'Moratuwa',
            'province' => 'Western Province',
            'phone' => '+94 77 654 3210',
            'experience' => '12 Years',
            'registered_day' => '3 days ago',
            'registered_time' => '02:40 PM',
            'nic_status' => 'Verified Doc',
            'nic_verified' => true,
            'police_clearance' => 'Approved',
            'status' => 'approved'
        ],
    ];

    $_SESSION['wedalink_listings'] = [
        [
            'id' => 'REQ-8821',
            'title' => 'Emergency Water Leak in Bathroom Ceiling',
            'type' => 'request',
            'category' => 'Plumbing',
            'match_score' => '98% Match',
            'author' => 'Malik Samarakoon (Battaramulla)',
            'author_type' => 'user',
            'price_or_match' => '98% Match',
            'time' => '15m ago',
            'status' => 'pending'
        ],
        [
            'id' => 'EQ-3092',
            'title' => 'Bosch Rotary Hammer Drill (GBH 2-26)',
            'type' => 'equipment',
            'category' => 'Equipment Rental',
            'match_score' => 'LKR 1,500/day',
            'author' => 'Lanka Tool Hire (Maharagama)',
            'author_type' => 'business',
            'price_or_match' => 'LKR 1,500/day',
            'time' => '32m ago',
            'status' => 'pending'
        ],
        [
            'id' => 'REQ-9014',
            'title' => 'Split AC Compressor Not Cooling',
            'type' => 'request',
            'category' => 'AC Repair',
            'match_score' => '95% Match',
            'author' => 'Anoma Senanayake (Dehiwala)',
            'author_type' => 'user',
            'price_or_match' => '95% Match',
            'time' => '1h ago',
            'status' => 'pending'
        ],
    ];

    $_SESSION['wedalink_logs'] = [
        [
            'id' => 101,
            'action' => 'Admin approved provider Chaminda Silva (AC Tech - Negombo)',
            'detail' => 'Verification checklist complete (NVQ Cert validated)',
            'time' => '12m ago',
            'type' => 'approval'
        ],
        [
            'id' => 102,
            'action' => 'Admin removed duplicate listing #EQ-4091',
            'detail' => 'Flagged as redundant posting in Maharagama node',
            'time' => '45m ago',
            'type' => 'removal'
        ],
        [
            'id' => 103,
            'action' => 'Admin resolved flagged review #REV-88',
            'detail' => 'Mutual resolution recorded between customer & electrician',
            'time' => '2h ago',
            'type' => 'review'
        ],
    ];

    $_SESSION['wedalink_service_requests'] = [
        [
            'id' => 'SR-1042',
            'time_ago' => '14 mins ago',
            'customer_name' => 'Malik Samarakoon',
            'customer_sub' => 'NIC Verified',
            'customer_initials' => 'MS',
            'customer_color' => 'blue',
            'title' => 'Emergency water leak in main bathroom ceiling pipe, water dripping',
            'badges' => [
                ['text' => '2 Photos Attached', 'type' => 'media'],
                ['text' => 'Requires Licensed Plumber', 'type' => 'specialist']
            ],
            'category' => 'Plumbing',
            'confidence' => '98%',
            'confidence_status' => 'Verified',
            'city' => 'Battaramulla',
            'district' => 'Colombo District',
            'urgency' => 'High',
            'status' => 'Open',
            'is_flagged' => false
        ],
        [
            'id' => 'SR-1041',
            'time_ago' => '32 mins ago',
            'customer_name' => 'Anoma Senanayake',
            'customer_sub' => 'Regular Homeowner',
            'customer_initials' => 'AS',
            'customer_color' => 'teal',
            'title' => 'Master bedroom inverter split AC blowing warm air, outdoor unit fan...',
            'badges' => [
                ['text' => 'Voice Note (Sinhala) Transcribed', 'type' => 'voice']
            ],
            'category' => 'AC Repair',
            'confidence' => '95%',
            'confidence_status' => 'Matched',
            'city' => 'Dehiwala',
            'district' => 'Colombo South',
            'urgency' => 'Normal',
            'status' => 'Open',
            'is_flagged' => false
        ],
        [
            'id' => 'SR-1040',
            'time_ago' => '1 hr ago',
            'customer_name' => 'Gayan Wickramasinghe',
            'customer_sub' => 'Phone Verified',
            'customer_initials' => 'GW',
            'customer_color' => 'cyan',
            'title' => 'Main circuit breaker trips whenever electric oven and water heater run...',
            'badges' => [
                ['text' => 'Electrical Hazard Flag', 'type' => 'danger'],
                ['text' => 'Dispatching Local Certified Wireman', 'type' => 'specialist']
            ],
            'category' => 'Electrical',
            'confidence' => '97%',
            'confidence_status' => 'Confirmed',
            'city' => 'Kandy Town',
            'district' => 'Central Province',
            'urgency' => 'High',
            'status' => 'In Progress',
            'is_flagged' => false
        ],
        [
            'id' => 'SR-1039',
            'time_ago' => '3 hrs ago',
            'customer_name' => 'Dilani Perera',
            'customer_sub' => 'Maharagama Resident',
            'customer_initials' => 'DP',
            'customer_color' => 'slate',
            'title' => 'Custom wooden pantry cupboard hinge replacement and alignment in',
            'badges' => [
                ['text' => 'Job Fulfilled by Sri Lankan Craftsman', 'type' => 'info']
            ],
            'category' => 'Carpentry',
            'confidence' => '92%',
            'confidence_status' => 'High',
            'city' => 'Maharagama',
            'district' => 'Western Province',
            'urgency' => 'Low',
            'status' => 'Completed',
            'is_flagged' => false
        ],
        [
            'id' => 'SR-1038',
            'time_ago' => '5 hrs ago',
            'customer_name' => 'Flagged Request',
            'customer_sub' => 'Reported by 2 providers',
            'customer_initials' => '!',
            'customer_color' => 'red',
            'title' => 'Suspected duplicate commercial demolition post with spam contact...',
            'badges' => [
                ['text' => 'Automated Security Filter & Community Flags Triggered', 'type' => 'security_alert']
            ],
            'category' => 'Masonry',
            'confidence' => '61%',
            'confidence_status' => 'Low match score',
            'city' => 'Negombo',
            'district' => 'Gampaha District',
            'urgency' => 'High',
            'status' => 'Flagged',
            'is_flagged' => true
        ],
    ];

    $_SESSION['wedalink_equipment_fleet'] = [
        [
            'id' => 'EQ-101',
            'title' => 'Bosch Rotary Hammer Drill',
            'model' => 'Model: GBH 2-26 DFR • SN-77401-LK',
            'category' => 'Power Tools',
            'price' => 'LKR 1,500 /day',
            'image' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?w=600&auto=format&fit=crop&q=80',
            'owner' => 'Lanka Tool Hire',
            'location' => 'Maharagama, Colombo',
            'district' => 'Colombo',
            'meta_label' => 'Replacement Value',
            'meta_val' => 'LKR 38,000',
            'status' => 'pending',
            'is_flagged' => false
        ],
        [
            'id' => 'EQ-102',
            'title' => 'Aluminum Telescopic Ladder',
            'model' => 'Heavy Duty • Max Load 150kg',
            'category' => 'Ladders & Access',
            'price' => 'LKR 1,200 /day',
            'image' => 'https://images.unsplash.com/photo-1581783342308-f792dbdd27c5?w=600&auto=format&fit=crop&q=80',
            'owner' => 'Kamal Perera Hardware',
            'location' => 'Kandy Town',
            'district' => 'Kandy',
            'meta_label' => 'Rented Period',
            'meta_val' => '3 Days Left',
            'status' => 'rented',
            'is_flagged' => false
        ],
        [
            'id' => 'EQ-103',
            'title' => 'Makita Pressure Washer 130...',
            'model' => '1800W Induction • Model HW1300',
            'category' => 'Cleaning Equipment',
            'price' => 'LKR 2,800 /day',
            'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=600&auto=format&fit=crop&q=80',
            'owner' => 'Kandy Tool Depot',
            'location' => 'Kandy Central',
            'district' => 'Kandy',
            'meta_label' => 'Replacement Value',
            'meta_val' => 'LKR 65,000',
            'status' => 'pending',
            'is_flagged' => false
        ],
        [
            'id' => 'EQ-104',
            'title' => 'Rothenberger Pipe Threading',
            'model' => 'Range: 1/2 to 2 Inch • Supertronic 2SE',
            'category' => 'Plumbing Gear',
            'price' => 'LKR 4,500 /day',
            'image' => 'https://images.unsplash.com/photo-1581244277943-fe4a9c777189?w=600&auto=format&fit=crop&q=80',
            'owner' => 'Colombo Pro Plumbers Co.',
            'location' => 'Colombo 03 (Kollupitiya)',
            'district' => 'Colombo',
            'meta_label' => 'Replacement Value',
            'meta_val' => 'LKR 210,000',
            'status' => 'pending',
            'is_flagged' => false
        ],
        [
            'id' => 'EQ-105',
            'title' => 'DeWalt 12" Sliding Compound',
            'model' => 'DWS779 • Awaiting Return Inspection',
            'category' => 'Woodworking',
            'price' => 'LKR 2,200 /day',
            'image' => 'https://images.unsplash.com/photo-1572981779307-38b8cabb2407?w=600&auto=format&fit=crop&q=80',
            'owner' => 'Moratuwa Woodcrafts',
            'location' => 'Moratuwa',
            'district' => 'Colombo',
            'meta_label' => 'Rented By',
            'meta_val' => 'Sunil Builders (Checked In)',
            'status' => 'inspection',
            'is_flagged' => false
        ],
        [
            'id' => 'EQ-106',
            'title' => 'Honda 3" Submersible Trash...',
            'model' => '3 Inch Dewatering • Model WB30X',
            'category' => 'Dewatering',
            'price' => 'LKR 3,500 /day',
            'image' => 'https://images.unsplash.com/photo-1621905251918-48416bd8575a?w=600&auto=format&fit=crop&q=80',
            'owner' => 'Galle Marine & Tool Rentals',
            'location' => 'Galle Fort District',
            'district' => 'Galle',
            'meta_label' => 'Flagged Date',
            'meta_val' => 'Today, 09:30 AM',
            'status' => 'flagged',
            'is_flagged' => true,
            'flag_reason' => 'Flag: Missing mandatory maintenance log photos'
        ],
    ];

    $_SESSION['wedalink_reviews_reports'] = [
        [
            'id' => 'REV-104',
            'rating' => '5.0',
            'rating_type' => 'Standard',
            'stars' => 5,
            'is_flagged' => false,
            'author_name' => 'Malik Samarakoon',
            'author_role' => 'Customer',
            'target_name' => 'Kasun Perera',
            'target_role' => 'Electrician',
            'target_color' => 'blue',
            'job_id' => 'JOB-104',
            'review_text' => 'Kasun arrived exactly on time in Battaramulla, fixed the distribution board tripping issue within 45 mins. Very polite and professional.',
            'time_location' => 'Today, 02:40 PM • Western Province',
            'payment_info' => 'Verified Invoice: LKR 4,800 Paid via Platform',
            'status' => 'approved'
        ],
        [
            'id' => 'REV-098',
            'rating' => '1.0',
            'rating_type' => 'FLAGGED',
            'stars' => 1,
            'is_flagged' => true,
            'flag_title' => 'Off-platform payment solicitation report',
            'author_name' => 'Anoma Senanayake',
            'author_role' => 'Customer',
            'target_name' => 'Ruwan Jayasinghe',
            'target_role' => 'AC Tech',
            'target_color' => 'teal',
            'job_id' => 'JOB-098',
            'review_text' => 'Technician asked for extra cash payment outside the platform for gas refill without quote. Unprofessional behavior.',
            'time_location' => 'Yesterday, 11:58 AM • Dehiwala',
            'alert_info' => 'Related flagged chat available for inspection',
            'status' => 'flagged'
        ],
        [
            'id' => 'REV-092',
            'rating' => '5.0',
            'rating_type' => 'Provider Rating',
            'stars' => 5,
            'is_flagged' => false,
            'author_name' => 'Nimal Fernando',
            'author_role' => 'Plumber',
            'author_color' => 'blue',
            'target_name' => 'Dilani Perera',
            'target_role' => 'Customer',
            'job_id' => 'JOB-092',
            'review_text' => 'Great customer, work area was clear and ready, prompt verification.',
            'time_location' => '2 days ago • Colombo 07',
            'payment_info' => 'Job Completed: Drain Pipe Realignment (LKR 3,500)',
            'status' => 'approved'
        ]
    ];

    $_SESSION['wedalink_audit_logs'] = [
        [
            'log_id' => '#LOG-8842',
            'timestamp_main' => 'Today, 11:24 AM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => 'today',
            'admin_name' => 'A.K.N.M. Alahakoon',
            'admin_initials' => 'AA',
            'admin_color' => 'blue',
            'admin_role' => 'System Admin',
            'action_label' => 'Approved Provider',
            'action_variant' => 'teal',
            'action_icon' => 'shield-check',
            'category' => 'approvals',
            'target_title' => 'Provider #PR-204',
            'target_sub' => 'Kasun Perera (Electrician)',
            'notes' => 'Verified 8 yrs experience, domestic wiring credentials & phone +94 77 123 4567',
            'status' => 'Success',
            'status_variant' => 'success',
        ],
        [
            'log_id' => '#LOG-8841',
            'timestamp_main' => 'Today, 10:45 AM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => 'today',
            'admin_name' => 'A.K.N.M. Alahakoon',
            'admin_initials' => 'AA',
            'admin_color' => 'blue',
            'admin_role' => 'System Admin',
            'action_label' => 'Removed Listing',
            'action_variant' => 'danger',
            'action_icon' => 'trash',
            'category' => 'moderation',
            'target_title' => 'Equipment #EQ-4091',
            'target_sub' => 'Duplicate Hammer Drill',
            'notes' => 'Duplicate listing identified by provider in Maharagama; removed duplicate entry per policy.',
            'status' => 'Completed',
            'status_variant' => 'completed',
        ],
        [
            'log_id' => '#LOG-8840',
            'timestamp_main' => 'Today, 09:12 AM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => 'today',
            'admin_name' => 'A.K.N.M. Alahakoon',
            'admin_initials' => 'AA',
            'admin_color' => 'blue',
            'admin_role' => 'System Admin',
            'action_label' => 'Reassigned Category',
            'action_variant' => 'info',
            'action_icon' => 'swap',
            'category' => 'moderation',
            'target_title' => 'Service Request #SR-1039',
            'target_sub' => 'Residential Leak Assessment',
            'notes' => 'AI categorized as General Handyman; reclassified to Plumbing based on ceiling pipe photo.',
            'status' => 'Updated',
            'status_variant' => 'updated',
        ],
        [
            'log_id' => '#LOG-8839',
            'timestamp_main' => 'Yesterday, 04:30 PM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '7d',
            'admin_name' => 'Marcus Vance',
            'admin_initials' => 'MV',
            'admin_color' => 'slate',
            'admin_role' => 'Moderator',
            'action_label' => 'Warned Provider',
            'action_variant' => 'danger',
            'action_icon' => 'alert',
            'category' => 'suspensions',
            'target_title' => 'Provider #PR-189',
            'target_sub' => 'Ruwan Jayasinghe',
            'notes' => 'Flagged for off-platform cash surcharge inquiry on Job #JOB-098; first formal warning issued.',
            'status' => 'Warning Issued',
            'status_variant' => 'warning-red',
        ],
        [
            'log_id' => '#LOG-8838',
            'timestamp_main' => 'Yesterday, 02:15 PM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '7d',
            'admin_name' => 'A.K.N.M. Alahakoon',
            'admin_initials' => 'AA',
            'admin_color' => 'blue',
            'admin_role' => 'System Admin',
            'action_label' => 'Approved Provider',
            'action_variant' => 'teal',
            'action_icon' => 'shield-check',
            'category' => 'approvals',
            'target_title' => 'Provider #PR-203',
            'target_sub' => 'Nimal Fernando (Plumber)',
            'notes' => 'Verified trade experience in Kandy & valid contact credentials; profile unlocked for dispatch.',
            'status' => 'Success',
            'status_variant' => 'success',
        ],
        [
            'log_id' => '#LOG-8837',
            'timestamp_main' => '2 days ago, 11:00 AM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '7d',
            'admin_name' => 'A.K.N.M. Alahakoon',
            'admin_initials' => 'AA',
            'admin_color' => 'blue',
            'admin_role' => 'System Admin',
            'action_label' => 'Hidden Review',
            'action_variant' => 'danger',
            'action_icon' => 'eye-off',
            'category' => 'reviews',
            'target_title' => 'Review #REV-088',
            'target_sub' => 'User ID: #USR-9024',
            'notes' => 'Abusive language detected and reported by service technician; violated platform conduct guidelines.',
            'status' => 'Hidden',
            'status_variant' => 'hidden',
        ],
        [
            'log_id' => '#LOG-8836',
            'timestamp_main' => '2 days ago, 08:45 AM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '7d',
            'admin_name' => 'Marcus Vance',
            'admin_initials' => 'MV',
            'admin_color' => 'slate',
            'admin_role' => 'Moderator',
            'action_label' => 'Approved Equipment',
            'action_variant' => 'teal',
            'action_icon' => 'check-circle',
            'category' => 'moderation',
            'target_title' => 'Equipment #EQ-4088',
            'target_sub' => 'Rothenberger Pipe Threader',
            'notes' => 'Owner Colombo Pro Plumbers verified tool condition & daily rental rate of LKR 4,500.',
            'status' => 'Success',
            'status_variant' => 'success',
        ],
        [
            'log_id' => '#LOG-8835',
            'timestamp_main' => '3 days ago, 05:10 PM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '7d',
            'admin_name' => 'A.K.N.M. Alahakoon',
            'admin_initials' => 'AA',
            'admin_color' => 'blue',
            'admin_role' => 'System Admin',
            'action_label' => 'Approved Provider',
            'action_variant' => 'teal',
            'action_icon' => 'shield-check',
            'category' => 'approvals',
            'target_title' => 'Provider #PR-201',
            'target_sub' => 'Chaminda Silva (AC Tech)',
            'notes' => 'NVQ Level 4 certificate and Negombo workshop address verified via police clearance.',
            'status' => 'Success',
            'status_variant' => 'success',
        ],
        [
            'log_id' => '#LOG-8834',
            'timestamp_main' => '3 days ago, 01:40 PM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '7d',
            'admin_name' => 'Marcus Vance',
            'admin_initials' => 'MV',
            'admin_color' => 'slate',
            'admin_role' => 'Moderator',
            'action_label' => 'Resolved Dispute',
            'action_variant' => 'info',
            'action_icon' => 'swap',
            'category' => 'reviews',
            'target_title' => 'Review #REV-084',
            'target_sub' => 'Job #JOB-084 (Dehiwala)',
            'notes' => 'Mutual resolution recorded between homeowner and electrician after invoice adjustment.',
            'status' => 'Completed',
            'status_variant' => 'completed',
        ],
        [
            'log_id' => '#LOG-8833',
            'timestamp_main' => '4 days ago, 03:22 PM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '7d',
            'admin_name' => 'A.K.N.M. Alahakoon',
            'admin_initials' => 'AA',
            'admin_color' => 'blue',
            'admin_role' => 'System Admin',
            'action_label' => 'Suspended Account',
            'action_variant' => 'danger',
            'action_icon' => 'alert',
            'category' => 'suspensions',
            'target_title' => 'Provider #PR-174',
            'target_sub' => 'Saman Kumara (Masonry)',
            'notes' => 'Temporary 7-day suspension following repeated unverified deposit requests in Galle.',
            'status' => 'Warning Issued',
            'status_variant' => 'warning-red',
        ],
        [
            'log_id' => '#LOG-8832',
            'timestamp_main' => '5 days ago, 10:15 AM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '7d',
            'admin_name' => 'Marcus Vance',
            'admin_initials' => 'MV',
            'admin_color' => 'slate',
            'admin_role' => 'Moderator',
            'action_label' => 'Approved Equipment',
            'action_variant' => 'teal',
            'action_icon' => 'check-circle',
            'category' => 'moderation',
            'target_title' => 'Equipment #EQ-4079',
            'target_sub' => 'Makita Pressure Washer 130',
            'notes' => 'Verified serial number and replacement valuation (LKR 65,000) for Kandy Tool Depot.',
            'status' => 'Success',
            'status_variant' => 'success',
        ],
        [
            'log_id' => '#LOG-8831',
            'timestamp_main' => '6 days ago, 04:05 PM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '7d',
            'admin_name' => 'A.K.N.M. Alahakoon',
            'admin_initials' => 'AA',
            'admin_color' => 'blue',
            'admin_role' => 'System Admin',
            'action_label' => 'Approved Provider',
            'action_variant' => 'teal',
            'action_icon' => 'shield-check',
            'category' => 'approvals',
            'target_title' => 'Provider #PR-198',
            'target_sub' => 'Dinesh Bandara (Electrician)',
            'notes' => 'Generator sync & solar inverter credentials validated for Gampaha dispatch zone.',
            'status' => 'Success',
            'status_variant' => 'success',
        ],
        [
            'log_id' => '#LOG-8830',
            'timestamp_main' => '8 days ago, 11:50 AM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '30d',
            'admin_name' => 'Marcus Vance',
            'admin_initials' => 'MV',
            'admin_color' => 'slate',
            'admin_role' => 'Moderator',
            'action_label' => 'Hidden Review',
            'action_variant' => 'danger',
            'action_icon' => 'eye-off',
            'category' => 'reviews',
            'target_title' => 'Review #REV-079',
            'target_sub' => 'User ID: #USR-8812',
            'notes' => 'Removed promotional spam link embedded inside customer feedback text.',
            'status' => 'Hidden',
            'status_variant' => 'hidden',
        ],
        [
            'log_id' => '#LOG-8829',
            'timestamp_main' => '10 days ago, 09:30 AM',
            'timestamp_sub' => 'UTC+5:30 Colombo',
            'date_range' => '30d',
            'admin_name' => 'A.K.N.M. Alahakoon',
            'admin_initials' => 'AA',
            'admin_color' => 'blue',
            'admin_role' => 'System Admin',
            'action_label' => 'Removed Listing',
            'action_variant' => 'danger',
            'action_icon' => 'trash',
            'category' => 'moderation',
            'target_title' => 'Service Request #SR-1012',
            'target_sub' => 'Commercial Demolition Post',
            'notes' => 'Automated security filter flagged duplicate spam contact numbers; listing archived.',
            'status' => 'Completed',
            'status_variant' => 'completed',
        ],
    ];

    $_SESSION['wedalink_data_initialized'] = true;
}

/**
 * Get active pending providers count
 */
function getPendingProvidersCount(): int {
    $count = 0;
    foreach ($_SESSION['wedalink_providers'] as $p) {
        if ($p['status'] === 'pending') {
            $count++;
        }
    }
    return $count;
}

/**
 * Get counts grouped by category
 */
function getProviderCategoryCounts(): array {
    $counts = [
        'all' => 0,
        'Electrician' => 0,
        'Plumber' => 0,
        'AC Tech' => 0,
    ];
    foreach ($_SESSION['wedalink_providers'] as $p) {
        if ($p['status'] === 'pending') {
            $counts['all']++;
            if (isset($counts[$p['trade']])) {
                $counts[$p['trade']]++;
            }
        }
    }
    return $counts;
}

/**
 * Get pending moderation listings count
 */
function getPendingListingsCount(): int {
    $count = 0;
    foreach ($_SESSION['wedalink_listings'] as $item) {
        if ($item['status'] === 'pending') {
            $count++;
        }
    }
    return $count;
}
