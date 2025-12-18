<?php
include("db_connect.php");

// Define friendly keywords mapping
$keywords_map = [
    'admission' => [
        'keyword' => 'Admission',
        'description' => 'Admission – Admission for new students starts in July. Please bring B-form, last result card, and recent photos. Office timing: 9AM to 4PM. Contact: 034986754 for guidance. For more details please go to the Admission page.',
        'aliases' => ['admisn','adm','ad','admis','admissn','admsn']
    ],
    'home' => [
        'keyword' => 'Home Page',
        'description' => 'Welcome to our school website! Here you can find latest news, updates, and access to all school resources.',
        'aliases' => ['homepage','hm','homep']
    ],
    'about' => [
        'keyword' => 'About School',
        'description' => 'Our school is dedicated to providing quality education and developing students in a safe and nurturing environment.',
        'aliases' => ['abaut','abbo','abt','ab']
    ],
    'contact' => [
        'keyword' => 'Contact',
        'description' => 'You can contact us at 034986754 or visit the school office from 9AM to 4PM.',
        'aliases' => ['cont','con','conct','contect','cnt','ct']
    ],
    'education' => [
        'keyword' => 'Education',
        'description' => 'We offer a comprehensive curriculum including Science, Arts, Mathematics, and Computer Studies.',
        'aliases' => ['edu','ed','educ']
    ],
    'subject' => [
        'keyword' => 'Subjects',
        'description' => 'Subjects include English, Urdu, Mathematics, Science, Computer Studies, and Social Studies.',
        'aliases' => ['sub','subject','subs','sbj']
    ],
    'location' => [
        'keyword' => 'Location',
        'description' => 'Our school is located at Upper Chitral Yarkhon Shoust. Main road Brogil Valley.',
        'aliases' => ['loc','location','lo','lctn']
    ],
    'facility' => [
        'keyword' => 'Facilities',
        'description' => 'Facilities include modern classrooms, labs, library, competitions, scholarship, playgrounds, and sports facilities.',
        'aliases' => ['fac','facility','facil','facilities','facl']
    ],
    'teacher' => [
        'keyword' => 'Teachers',
        'description' => 'Our qualified teachers are committed to providing high-quality education and personal guidance.',
        'aliases' => ['tch','teacher','teach','tchr']
    ],
    'scholarship' => [
        'keyword' => 'Scholarship',
        'description' => 'Merit-based and need-based scholarships are available. Apply at the school office or online.',
        'aliases' => ['sch','scholar','schlr','schlrship']
    ],
    'application' => [
        'keyword' => 'Application',
        'description' => 'Download the admission application form from our website or go to Admission page.',
        'aliases' => ['app','application','appl']
    ],
    'apply' => [
        'keyword' => 'Apply',
        'description' => 'Submit your completed application form along with required documents at the school office.',
        'aliases' => ['ap','apply','aply']
    ],
    'fee' => [
        'keyword' => 'Fee Structure',
        'description' => 'Information regarding fees, classes, and their structure can be found in the Curriculum section or Admission page.',
        'aliases' => ['fe','f e','f.e','f-e','fstructure']
    ]
];

// Get search query
$search = isset($_GET['query']) ? strtolower(trim($_GET['query'])) : '';

$results = [];

if (!empty($search)) {
    // Check friendly keywords and aliases
    foreach ($keywords_map as $key => $info) {
        // Check main keyword (case-insensitive)
        if (strpos(strtolower($info['keyword']), $search) !== false) {
            $results[] = $info;
        } 
        // Check aliases
        else {
            foreach ($info['aliases'] as $alias) {
                if (strpos(strtolower($alias), $search) !== false) {
                    $results[] = $info;
                    break; // Stop checking aliases once matched
                }
            }
        }
    }

    // If nothing found, fallback to database search
    if (empty($results)) {
        $search_db = mysqli_real_escape_string($conn, $search);
        $sql = "SELECT * FROM info WHERE keyword LIKE '%$search_db%' OR description LIKE '%$search_db%'";
        $query_result = mysqli_query($conn, $sql);
        if ($query_result && mysqli_num_rows($query_result) > 0) {
            while ($row = mysqli_fetch_assoc($query_result)) {
                $results[] = ['keyword' => $row['keyword'], 'description' => $row['description']];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
    <!-- Include Bootstrap once -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Search page specific styling to avoid Nav.php conflicts */
        body.search-page { background: #17471cff; font-family: Arial, sans-serif; }
        .search-page .search-container { max-width: 700px; margin: auto; padding-top: 40px; }
        .search-page .result-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .search-page .title { font-size: 28px; font-weight: bold; color: #fafafaff; }
        .search-page .keyword { color: #000000ff; font-size: 18px; font-weight: bold; }
        .search-page .description { font-size: 17px; color: #1438f0ff; margin-top: 10px; }
        .search-page .footer-text { margin-top:30px; color: #f8faf7ff; font-size: 14px; text-align:center; }
    </style>
</head>
<body class="search-page">

<?php include("Nav.php"); ?>  

<div class="search-container" style="margin-top:20px;">

    <p class="title">Search Results for: <span style="color:red;">“<?php echo htmlspecialchars($search); ?>”</span></p>

    <?php if (!empty($results)): ?>
        <?php foreach ($results as $res): ?>
            <div class="result-box">
                <div class="keyword"><?php echo htmlspecialchars($res['keyword']); ?></div>
                <div class="description"><?php echo htmlspecialchars($res['description']); ?></div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="result-box"><p>No information found. Please try another keyword like admission, contact, scholarship, etc.</p></div>
    <?php endif; ?>

    <p class="footer-text">GHSS Information Search System</p>
</div>
 <?php include("Footer.php"); ?>
</body>
</html>
