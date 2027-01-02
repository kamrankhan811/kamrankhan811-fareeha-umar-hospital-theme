<?php
/**
 * One-time starter content, created when the theme is first activated:
 * pages (with the copy from the content & SEO brief), services, leadership,
 * menus, front page and permalinks. Existing pages with the same slug are kept.
 *
 * Services marked 'draft' need department confirmation before publishing
 * (per the content brief). Clinical copy must be approved by the hospital's
 * medical reviewer.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Convert simple one-element-per-line HTML to block markup so it is editable in Gutenberg.
 * Supported lines: <p>, <h2>, <h3>, <ul>/<ol> with <li>, and "Q? | Answer" FAQ lines prefixed with "?? ".
 *
 * @param string $html Source.
 */
function fuh_blocks( $html ) {
	$out = '';
	foreach ( preg_split( '/\R/', trim( $html ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( 0 === strpos( $line, '?? ' ) ) {
			list( $q, $a ) = array_map( 'trim', explode( '|', substr( $line, 3 ), 2 ) );
			$out .= "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>{$q}</summary><!-- wp:paragraph -->\n<p>{$a}</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n\n";
		} elseif ( preg_match( '#^<h([23])>(.*)</h\1>$#', $line, $m ) ) {
			$attr = '3' === $m[1] ? ' {"level":3}' : '';
			$out .= "<!-- wp:heading{$attr} -->\n<h{$m[1]} class=\"wp-block-heading\">{$m[2]}</h{$m[1]}>\n<!-- /wp:heading -->\n\n";
		} elseif ( preg_match( '#^<(ul|ol)>(.*)</\1>$#', $line, $m ) ) {
			$attr  = 'ol' === $m[1] ? ' {"ordered":true}' : '';
			$items = '';
			preg_match_all( '#<li>(.*?)</li>#', $m[2], $li );
			foreach ( $li[1] as $item ) {
				$items .= "<!-- wp:list-item -->\n<li>{$item}</li>\n<!-- /wp:list-item -->\n";
			}
			$out .= "<!-- wp:list{$attr} -->\n<{$m[1]} class=\"wp-block-list\">{$items}</{$m[1]}>\n<!-- /wp:list -->\n\n";
		} else {
			$p    = preg_replace( '#^<p>(.*)</p>$#', '$1', $line );
			$out .= "<!-- wp:paragraph -->\n<p>{$p}</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return $out;
}

/** Pages: slug => [title, template, content, seo title, seo description]. */
function fuh_starter_pages() {
	return array(
		'home'                       => array(
			'Home',
			'',
			'<h2>Why contact Fareeha Umar Hospital?</h2>
<ul><li>A local healthcare facility serving Lodhran and surrounding communities.</li><li>Maternity and women’s health are central to the hospital’s service identity.</li><li>24/7 emergency access, as confirmed by the hospital.</li><li>Clear information about services, appointments and availability.</li><li>A commitment to respectful communication and patient dignity.</li></ul>
<h2>A local hospital for Lodhran</h2>
<p>Fareeha Umar Hospital &amp; Maternity Home is located in Lodhran, Punjab, Pakistan, near THQ Level (Old Family &amp; Children) Hospital. Patients travelling from nearby communities can contact the hospital for directions and to confirm the service they need before visiting.</p>
<p>For urgent medical concerns, emergency services are available 24 hours a day, 7 days a week. For consultations, maternity arrangements, procedures and diagnostic services, please contact the hospital to confirm the relevant team and current availability.</p>
<h2>Frequently asked questions</h2>
?? Where is Fareeha Umar Hospital located? | Fareeha Umar Hospital &amp; Maternity Home is in Lodhran, Punjab, Pakistan, near THQ Level (Old Family &amp; Children) Hospital. Use the Get Directions link or call the hospital to confirm the route.
?? Does the hospital provide emergency services? | Yes. The hospital has confirmed 24/7 emergency services. For an emergency, call the hospital directly. For ambulance assistance in Punjab, call Rescue 1122.
?? Can I enquire about maternity services? | Yes. Contact the hospital to ask about antenatal consultations, maternity arrangements and the current availability of the relevant clinical team.
?? Are normal delivery and C-section available? | Please contact the hospital to confirm current availability. The appropriate delivery method depends on the mother’s and baby’s clinical condition and the resources available at the time.
?? How do I ask about a doctor or appointment? | Use the online appointment form or call the hospital and ask for the relevant department, consultant availability and appointment timings.',
			'',
			'',
		),
		'about-us'                   => array(
			'About Us',
			'templates/about.php',
			'<h2>Healthcare that begins with listening</h2>
<p>Every patient comes to a hospital with a different concern. Some need advice during pregnancy, some are managing a women’s health condition, and others need urgent medical attention or help understanding a test or treatment. At Fareeha Umar Hospital &amp; Maternity Home, we aim to make that experience more straightforward through respectful communication, appropriate clinical assessment and clear information.</p>
<p>Located in Lodhran, Punjab, Fareeha Umar Hospital serves patients and families from the city and surrounding communities. Maternity care and women’s health are important parts of the hospital’s identity, alongside other hospital services.</p>
<h2>Our approach</h2>
<h3>Respect for every patient</h3>
<p>Patients should be treated with dignity, privacy and courtesy. Their questions and concerns deserve to be heard.</p>
<h3>Care guided by clinical assessment</h3>
<p>Medical decisions should be based on the patient’s history, examination, investigations where needed and the judgement of qualified healthcare professionals.</p>
<h3>Clear communication</h3>
<p>Patients and families should receive understandable information about the next steps, available options and when further care or referral is needed.</p>
<h3>Responsible service information</h3>
<p>We aim to keep information about doctors, services, timings and facilities accurate and up to date.</p>
<h2>Our vision</h2>
<p>To be a trusted local healthcare institution in Lodhran, known for respectful patient care, responsible clinical practice and continuous improvement.</p>
<h2>Our mission</h2>
<p>To make appropriate healthcare easier to access for women, mothers and families through patient-focused services, clear communication and professional clinical care.</p>
<h2>Hospital licensing and standards</h2>
<p>Fareeha Umar Hospital &amp; Maternity Home is registered with the Punjab Healthcare Commission (PHC). Licence number: <strong>RL No. 2062367060</strong>.</p>',
			'About Us | Fareeha Umar Hospital & Maternity Home, Lodhran',
			'Learn about Fareeha Umar Hospital & Maternity Home in Lodhran, its patient-focused approach, maternity services and commitment to accessible healthcare.',
		),
		'services'                   => array(
			'Our Services',
			'templates/services.php',
			'<p>Fareeha Umar Hospital &amp; Maternity Home offers women’s health, maternity and family healthcare services in Lodhran. Select a service to learn more, then call the hospital or request an appointment to confirm the clinician available.</p>',
			'Medical Services in Lodhran | Fareeha Umar Hospital',
			'Gynaecology, maternity, pediatrics, surgery, urology, orthopaedics, ENT and 24/7 emergency services at Fareeha Umar Hospital & Maternity Home, Lodhran.',
		),
		'doctors'                    => array(
			'Our Doctors',
			'templates/doctors.php',
			'<p>Choosing a healthcare professional is an important decision. This section provides information about the doctors and clinical professionals associated with Fareeha Umar Hospital. Profiles are published after the hospital verifies each person’s qualifications, professional registration and current association with the facility.</p>',
			'Doctors and Consultants | Fareeha Umar Hospital, Lodhran',
			'Find information about doctors and consultants at Fareeha Umar Hospital in Lodhran. Contact the hospital to confirm specialties and consultation timings.',
		),
		'appointment'                => array(
			'Book An Appointment',
			'templates/appointment.php',
			'<p>Request an OPD appointment online. Choose the department and your preferred date; our front desk will call you to confirm the time and the doctor available.</p>
<p>Please bring previous prescriptions, investigation and ultrasound reports, and a list of the medicines you currently take.</p>',
			'Book an Appointment | Fareeha Umar Hospital, Lodhran',
			'Request an appointment at Fareeha Umar Hospital & Maternity Home, Lodhran. OPD daily, 12 PM to 3 PM and 4 PM to 10 PM. Emergency services 24/7.',
		),
		'contact-us'                 => array(
			'Contact Us',
			'templates/contact.php',
			'<h2>How can we help?</h2>
<p>For emergency assistance, call the hospital directly. For appointments, maternity enquiries, gynaecology consultations, laboratory tests or other services, contact the hospital to confirm the appropriate department and current availability.</p>
<h2>Before you visit</h2>
<p>Please call to confirm the service you need, the relevant clinician’s availability, consultation timings, charges and any preparation or documents required. In an emergency, do not wait for a website form or email response.</p>
<p>Please do not send detailed medical histories, CNIC numbers or medical documents through this form.</p>',
			'Contact Fareeha Umar Hospital Lodhran | Phone & Address',
			'Contact Fareeha Umar Hospital & Maternity Home in Lodhran for emergency assistance, maternity enquiries, gynaecology consultations and hospital information.',
		),
		'frequently-asked-questions' => array(
			'Frequently Asked Questions',
			'templates/faq.php',
			'?? Where is Fareeha Umar Hospital located? | Fareeha Umar Hospital &amp; Maternity Home is in Lodhran, Punjab, Pakistan, near THQ Level (Old Family &amp; Children) Hospital. Use the directions link or call the hospital before travelling.
?? Does the hospital provide 24/7 emergency services? | Yes. The hospital has confirmed 24/7 emergency services. Call the hospital directly for urgent assistance. Call Rescue 1122 for ambulance support in Punjab when needed.
?? Does the hospital provide maternity care? | Maternity care is a primary focus of the hospital. Contact the hospital to confirm the current maternity consultation and admission arrangements.
?? Can I enquire about normal delivery? | Yes. Contact the hospital to confirm current availability, the responsible clinical team and whether the service is suitable for your medical circumstances.
?? Is C-section delivery available? | Please contact the hospital to confirm current C-section arrangements, including obstetric, anaesthesia, theatre and newborn support.
?? Where can I get gynaecology care in Lodhran? | Contact Fareeha Umar Hospital to ask about current gynaecology consultation availability and timings, or request an appointment online.
?? What is PCOS? | Polycystic ovary syndrome is a hormonal condition that can affect menstrual cycles, ovulation and metabolic health. Diagnosis requires assessment by a qualified healthcare professional.
?? When should I seek help for pregnancy bleeding? | Seek urgent medical assessment for bleeding during pregnancy, especially if it is heavy or accompanied by pain, dizziness or fainting.
?? Does the hospital have a laboratory? | The hospital has pathology laboratory resources. Contact the hospital to confirm which tests are currently available and their preparation requirements.
?? Does the hospital have blood bank resources? | The hospital has blood bank resources. Confirm the required blood group or component and current availability directly with the hospital.
?? What are the OPD timings? | OPD runs daily, 12:00 PM to 03:00 PM and 04:00 PM to 10:00 PM. Emergency services are available 24/7.
?? How can I book an appointment? | Use the online appointment form or call the hospital and ask about the relevant department, consultant availability and appointment timings.
?? What should I bring to a consultation? | Bring previous prescriptions, investigation reports, imaging reports, a list of current medicines and relevant medical records.
?? Is the website a substitute for medical advice? | No. Website information is general education and cannot replace a consultation, examination, diagnosis or treatment from a qualified healthcare professional.',
			'Hospital FAQs | Fareeha Umar Hospital & Maternity Home Lodhran',
			'Answers to common questions about Fareeha Umar Hospital in Lodhran, including emergency services, maternity care, gynaecology, appointments and facilities.',
		),
		'gallery'                    => array(
			'Gallery',
			'templates/gallery.php',
			'<p>A look inside Fareeha Umar Hospital &amp; Maternity Home, Lodhran.</p>',
			'Hospital Gallery | Fareeha Umar Hospital, Lodhran',
			'Photos of Fareeha Umar Hospital & Maternity Home in Lodhran: consultation rooms, maternity care and hospital facilities.',
		),
		'health-articles'            => array( 'Health Articles', '', '', 'Health Articles | Fareeha Umar Hospital, Lodhran', 'Medically reviewed articles on pregnancy, maternity, gynaecology and family health from Fareeha Umar Hospital, Lodhran.' ),
		'privacy-policy'             => array(
			'Privacy Policy',
			'',
			'<p>This policy explains how Fareeha Umar Hospital &amp; Maternity Home (“we”) handles information submitted through this website.</p>
<h2>What we collect</h2>
<p>When you request an appointment we collect the patient name, mobile number, selected department or doctor, preferred date and any short message you choose to add. We do not ask for CNIC numbers or detailed medical histories online.</p>
<h2>How we use it</h2>
<p>We use this information only to contact you about your request by phone or WhatsApp and to manage the appointment. We do not sell or share it for marketing.</p>
<h2>Who can see it</h2>
<p>Requests are stored privately on the website and are visible only to authorised hospital staff. A notification is sent to the hospital’s official email address.</p>
<h2>How long we keep it</h2>
<p>Appointment requests are deleted when no longer needed for the appointment, and in any case within 12 months.</p>
<h2>Analytics and cookies</h2>
<p>If enabled, Google Analytics is used to understand website traffic in aggregate.</p>
<h2>Your choices</h2>
<p>To ask about, correct or delete your information, contact the hospital using the details on the Contact Us page.</p>',
			'Privacy Policy | Fareeha Umar Hospital',
			'How Fareeha Umar Hospital & Maternity Home handles information submitted through its website and appointment form.',
		),
	);
}

/** Services: slug => [title, icon, home?, status, excerpt, content]. */
function fuh_starter_services() {
	$confirm = '<p>Contact Fareeha Umar Hospital to confirm current availability, the responsible clinician and consultation timings before visiting.</p>';
	return array(
		'gynaecology-in-lodhran'          => array(
			'Gynae & Obs', 'venus', 1, 'publish',
			'Complete women’s health, pregnancy, delivery & maternity care.',
			'<h2>Women’s health concerns deserve careful attention</h2>
<p>A woman’s health needs can change through adolescence, reproductive years, pregnancy and menopause. Symptoms such as irregular periods, pelvic pain, unusual discharge or unexpected bleeding should be discussed with a qualified healthcare professional, particularly when they persist or interfere with daily life.</p>
<h3>Irregular or painful periods</h3>
<p>Changes in menstrual cycles can have several causes, including hormonal conditions, thyroid disorders, stress and other medical problems. Persistent changes deserve assessment.</p>
<h3>PCOS</h3>
<p>Polycystic ovary syndrome can affect menstrual cycles, ovulation and metabolic health. Symptoms may include irregular periods, acne, excess facial hair or difficulty conceiving. Diagnosis requires clinical assessment and may involve investigations.</p>
<h3>Heavy menstrual bleeding</h3>
<p>Very heavy, prolonged or recurrent bleeding can contribute to anaemia and may have several underlying causes. Seek medical advice rather than self-treating repeatedly.</p>
<h3>Pelvic pain</h3>
<p>Pelvic or lower abdominal pain can arise from different gynaecological and non-gynaecological conditions. Sudden severe pain requires urgent assessment.</p>
<h3>Ovarian cysts and fibroids</h3>
<p>These conditions may cause no symptoms or may be associated with pain, pressure or bleeding. Evaluation and management depend on symptoms, examination and investigation findings.</p>
<h3>Fertility concerns</h3>
<p>Difficulty conceiving can involve either partner and may have several causes. A clinician can advise on the appropriate initial assessment and treatment options.</p>
<h3>Menopause</h3>
<p>Menopause may affect menstrual patterns, sleep, mood and bone health. Seek advice if symptoms are troublesome or if bleeding occurs after menopause.</p>
<h2>When should you seek medical advice?</h2>
<ul><li>Persistent or unusually heavy bleeding.</li><li>Severe or recurrent pelvic pain.</li><li>Repeated missed or irregular periods.</li><li>Unusual discharge, itching or irritation.</li><li>Difficulty conceiving or recurrent pregnancy loss.</li><li>Bleeding after menopause.</li><li>Any symptom that is severe, sudden or worsening.</li></ul>' . $confirm,
			'Gynaecologist in Lodhran | Fareeha Umar Hospital',
			'Looking for gynaecology care in Lodhran? Learn about menstrual concerns, PCOS, pelvic pain, fertility and menopause, and contact Fareeha Umar Hospital.',
		),
		'child-specialist-in-lodhran'     => array(
			'Child Specialist', 'baby', 1, 'publish',
			'Specialized care for infants, children & adolescents.',
			'<h2>Care for infants, children and adolescents</h2>
<p>Children are not small adults: their illnesses, medicine doses and warning signs differ. A pediatric consultation helps assess a child’s symptoms, growth and development, and decide whether tests, treatment or referral are needed.</p>
<h2>Common reasons to see a child specialist</h2>
<ul><li>Fever, cough, cold and ear pain.</li><li>Diarrhoea, vomiting or poor feeding.</li><li>Newborn check-ups and jaundice concerns.</li><li>Growth, weight and nutrition questions.</li><li>Vaccination advice.</li><li>Rashes, allergies and recurring infections.</li></ul>
<h2>When a child needs urgent care</h2>
<p>Seek emergency care immediately for difficulty breathing, a seizure, unusual drowsiness, signs of dehydration (no urine, very dry mouth), a newborn with fever, or any rapidly worsening illness.</p>' . $confirm,
			'Child Specialist in Lodhran | Fareeha Umar Hospital',
			'Pediatric care for infants, children and adolescents in Lodhran. Contact Fareeha Umar Hospital to confirm child specialist availability and timings.',
		),
		'surgical-services-in-lodhran'    => array(
			'General Surgery', 'scalpel', 1, 'publish',
			'A wide range of surgical procedures with modern facilities.',
			'<h2>Surgical care begins with an informed assessment</h2>
<p>Some health conditions require an operation or another procedure. Before surgery, a qualified clinician should explain the reason for the procedure, expected benefits, possible risks, alternatives and the care required afterwards.</p>
<h2>Before a procedure</h2>
<ul><li>Clinical consultation and review of medical history.</li><li>Examination and relevant investigations.</li><li>Discussion of benefits, risks and alternatives.</li><li>Anaesthesia assessment when required.</li><li>Explanation of preparation, admission and expected recovery.</li><li>Confirmation of follow-up and emergency contact arrangements.</li></ul>
<h2>After surgery</h2>
<p>Follow the treating team’s advice about wound care, medicines, activity, diet and follow-up. Seek medical advice promptly if symptoms worsen or signs of infection or other complications develop.</p>
<p>Contact Fareeha Umar Hospital to confirm the surgical specialties and specific procedures currently offered.</p>',
			'Surgical Services in Lodhran | Fareeha Umar Hospital',
			'Learn about surgical assessment and operation theatre resources at Fareeha Umar Hospital in Lodhran. Contact the hospital to confirm available procedures.',
		),
		'urology-in-lodhran'              => array(
			'Urology', 'kidney', 1, 'publish',
			'Diagnosis & treatment of urinary tract and kidney problems.',
			'<h2>Assessment for urinary and kidney-related problems</h2>
<p>Urology covers conditions of the kidneys, ureters, bladder and, in men, the prostate. Early assessment helps identify the cause of symptoms and the right treatment.</p>
<h2>Common reasons for a urology consultation</h2>
<ul><li>Pain or burning while passing urine.</li><li>Blood in the urine.</li><li>Kidney or ureteric stone pain.</li><li>Frequent urination, urgency or difficulty passing urine.</li><li>Recurrent urinary tract infections.</li><li>Prostate-related symptoms in men.</li></ul>
<h2>When to seek urgent care</h2>
<p>Severe flank pain with fever or vomiting, inability to pass urine, or heavy bleeding in the urine require urgent medical assessment.</p>' . $confirm,
			'Urology in Lodhran | Kidney Care | Fareeha Umar Hospital',
			'Assessment for kidney stones, urinary infections, prostate and bladder problems in Lodhran. Contact Fareeha Umar Hospital to confirm urology availability.',
		),
		'orthopaedics-in-lodhran'         => array(
			'Orthopedic', 'bone', 1, 'publish',
			'Treatment of bone, joint & muscle conditions.',
			'<h2>Care for bones, joints and muscles</h2>
<p>Orthopaedic problems range from injuries such as sprains and fractures to long-term conditions such as arthritis and back pain. A clinical assessment, sometimes with an X-ray or other investigation, guides the right treatment.</p>
<h2>Common reasons for an orthopaedic consultation</h2>
<ul><li>Fractures, sprains and sports injuries.</li><li>Knee, hip and shoulder pain.</li><li>Back and neck pain.</li><li>Arthritis and joint stiffness.</li><li>Bone health concerns, including after menopause.</li></ul>
<h2>When to seek urgent care</h2>
<p>A suspected broken bone, a deformed or very swollen limb, loss of sensation or a serious injury should be assessed urgently.</p>' . $confirm,
			'Orthopaedics in Lodhran | Fareeha Umar Hospital',
			'Orthopaedic assessment for fractures, joint pain, back pain and arthritis in Lodhran. Contact Fareeha Umar Hospital to confirm availability.',
		),
		'ent-specialist-in-lodhran'       => array(
			'ENT', 'ear', 1, 'publish',
			'Comprehensive ear, nose & throat (ENT) care.',
			'<h2>Ear, nose and throat care for all ages</h2>
<p>ENT problems are common in both children and adults and can affect hearing, breathing, sleep and swallowing.</p>
<h2>Common reasons for an ENT consultation</h2>
<ul><li>Ear pain, discharge or hearing difficulty.</li><li>Recurrent sore throat or tonsillitis.</li><li>Blocked nose, sinusitis and nasal allergies.</li><li>Nosebleeds.</li><li>Snoring and breathing problems during sleep.</li><li>Hoarseness of voice.</li></ul>
<h2>When to seek urgent care</h2>
<p>Difficulty breathing or swallowing, a nosebleed that will not stop, sudden hearing loss or a foreign body in the ear or nose need prompt medical attention.</p>' . $confirm,
			'ENT Specialist in Lodhran | Fareeha Umar Hospital',
			'Ear, nose and throat care in Lodhran for ear pain, tonsillitis, sinusitis and hearing problems. Contact Fareeha Umar Hospital to confirm ENT availability.',
		),
		'emergency-services-in-lodhran'   => array(
			'24/7 Emergency Services', 'heart-pulse', 0, 'publish',
			'Emergency care available 24 hours a day, 7 days a week.',
			'<h2>Emergency care is available 24 hours a day</h2>
<p>Medical emergencies can happen at any time. Fareeha Umar Hospital &amp; Maternity Home has confirmed 24/7 emergency services for patients in Lodhran. If you or a family member needs urgent medical attention, contact the hospital immediately so the team can guide you about access and the next steps.</p>
<h2>When to seek emergency medical help</h2>
<ul><li>Severe difficulty breathing or sudden chest pain.</li><li>Loss of consciousness, seizures or sudden confusion.</li><li>Severe bleeding or serious injury.</li><li>Severe abdominal pain or a rapidly worsening condition.</li><li>Pregnancy-related bleeding, severe pain, convulsions, severe headache with visual changes or reduced fetal movement after movements are established.</li><li>Any condition that appears life-threatening or is deteriorating quickly.</li></ul>
<h2>What to do</h2>
<ol><li>Call the hospital’s emergency number and explain the patient’s condition and location.</li><li>If ambulance support is needed in Punjab, call Rescue 1122.</li><li>Do not delay emergency care while waiting for a routine appointment or online response.</li><li>Bring current medicines, previous prescriptions and relevant medical records if doing so will not delay urgent care.</li></ol>
<p>This page provides general guidance and does not replace emergency medical assessment.</p>',
			'24/7 Emergency Services in Lodhran | Fareeha Umar Hospital',
			'Fareeha Umar Hospital in Lodhran has 24/7 emergency services. Call the hospital for urgent assistance and use Rescue 1122 for ambulance support when needed.',
		),
		'maternity-home-in-lodhran'       => array(
			'Maternity Care', 'heart', 0, 'publish',
			'Pregnancy consultations, delivery planning and postnatal care information.',
			'<h2>Support and information for the journey to motherhood</h2>
<p>Pregnancy and childbirth are significant experiences for a woman and her family. It is helpful to understand the available clinical team, emergency arrangements, newborn support, delivery options and referral pathways before labour begins. Contact the hospital to discuss pregnancy consultations, delivery planning and current maternity arrangements.</p>
<h2>Maternity care may include</h2>
<h3>Pregnancy assessment</h3>
<p>A clinician reviews pregnancy history, current symptoms and relevant reports to advise on appropriate follow-up.</p>
<h3>Antenatal consultations</h3>
<p>Regular pregnancy visits help monitor maternal health and pregnancy progress. The visit schedule depends on clinical needs.</p>
<h3>Delivery planning</h3>
<p>The mother and clinician discuss the expected delivery date, medical history, possible risks and appropriate delivery arrangements.</p>
<h3>Postnatal care</h3>
<p>After childbirth, the mother may need monitoring, wound or perineal care, breastfeeding support and follow-up. Newborn assessment and referral arrangements should also be discussed.</p>
<h2>Questions to ask before choosing a maternity facility</h2>
<ul><li>Which qualified clinician will be responsible for my care?</li><li>Who is available if labour starts at night?</li><li>What newborn resuscitation and stabilization support is available?</li><li>If a C-section is needed, is the obstetric, anaesthesia and theatre team available?</li><li>What is the referral plan if a mother or baby needs higher-level care?</li><li>What costs, admission requirements and documents should we prepare?</li></ul>',
			'Maternity Home in Lodhran | Fareeha Umar Hospital',
			'Looking for a maternity home in Lodhran? Contact Fareeha Umar Hospital for pregnancy consultations, maternity planning, delivery enquiries and postnatal care.',
		),
		'pregnancy-care-in-lodhran'       => array(
			'Pregnancy & Antenatal Care', 'clipboard', 0, 'publish',
			'Regular check-ups to monitor mother and baby through pregnancy.',
			'<h2>Regular care helps you understand each stage of pregnancy</h2>
<p>Antenatal care gives a pregnant woman an opportunity to discuss symptoms, review her health and receive advice about monitoring the pregnancy. The exact care plan should be individualized by a qualified healthcare professional.</p>
<h2>What happens during antenatal visits?</h2>
<ul><li>Review of medical and pregnancy history.</li><li>Blood pressure and general health assessment.</li><li>Discussion of symptoms, nutrition and prescribed medicines.</li><li>Review or recommendation of relevant investigations.</li><li>Assessment of pregnancy progress and fetal well-being as clinically appropriate.</li><li>Advice about warning signs, birth planning and follow-up.</li></ul>
<h2>Pregnancy warning signs</h2>
<p>Seek prompt medical assessment for vaginal bleeding, severe abdominal pain, severe headache or visual changes, sudden swelling, fever, persistent vomiting, fluid leakage or reduced fetal movement once movements have become established. Severe symptoms require urgent emergency attention.</p>
<h2>High-risk pregnancy</h2>
<p>Some pregnancies need closer monitoring because of an existing medical condition, previous pregnancy complications or a problem that develops during pregnancy. A clinician may recommend additional assessments or referral to a higher-level facility.</p>
<h2>Book or enquire</h2>
<p>Bring your antenatal record, previous ultrasound reports, investigation results and current medication list.</p>',
			'Pregnancy Care in Lodhran | Antenatal Consultations at FUH',
			'Learn about antenatal care, pregnancy check-ups and warning signs. Contact Fareeha Umar Hospital in Lodhran for information about pregnancy consultations.',
		),
		'normal-delivery-in-lodhran'      => array(
			'Normal Delivery', 'heart', 0, 'draft',
			'Information about vaginal birth and delivery planning.',
			'<h2>Understanding vaginal birth and delivery planning</h2>
<p>A normal vaginal delivery is the birth of a baby through the birth canal. Whether it is an appropriate option depends on the mother’s health, the baby’s position and condition, pregnancy history and the progress of labour. No delivery method can be guaranteed in advance.</p>
<h2>What can influence the delivery plan?</h2>
<ul><li>The mother’s medical and obstetric history.</li><li>The baby’s position and well-being.</li><li>The progress of labour.</li><li>Pregnancy complications or other risk factors.</li><li>Previous caesarean delivery or uterine surgery.</li><li>The availability of the clinical team and appropriate emergency support.</li></ul>
<h2>Availability at Fareeha Umar Hospital</h2>
<p>Patients seeking normal delivery in Lodhran should contact the hospital to confirm whether the service is available for their individual circumstances and at the time required. The final delivery decision is made by the responsible qualified clinician after assessment.</p>',
			'Normal Delivery in Lodhran | Maternity Enquiries at FUH',
			'Understand vaginal birth, labour and delivery planning. Contact Fareeha Umar Hospital in Lodhran to confirm current normal delivery arrangements.',
		),
		'c-section-delivery-in-lodhran'   => array(
			'C-Section', 'scalpel', 0, 'draft',
			'What mothers should know about caesarean delivery.',
			'<h2>When surgical delivery may be recommended</h2>
<p>A caesarean section is an operation in which a baby is delivered through incisions in the mother’s abdomen and uterus. It may be planned before labour or recommended during pregnancy or labour when a clinician determines that it is the more appropriate option.</p>
<h2>Possible reasons for a C-section</h2>
<ul><li>Certain fetal positions.</li><li>Some placenta-related complications.</li><li>Some multiple pregnancies.</li><li>Selected maternal medical or obstetric conditions.</li><li>Labour that does not progress safely.</li><li>Concerns about the health of the mother or baby.</li></ul>
<h2>Preparation and recovery</h2>
<p>A C-section requires pre-operative assessment, appropriate anaesthesia, a surgical team, an operating theatre, post-operative monitoring and a plan for newborn care. Follow the treating team’s instructions about wound care, medicines, activity, breastfeeding and follow-up.</p>
<h2>Availability notice</h2>
<p>Contact Fareeha Umar Hospital to confirm whether C-section delivery is currently available and whether the required obstetric, anaesthesia, theatre, blood and newborn support arrangements are in place.</p>',
			'C-Section Delivery in Lodhran | Information & Enquiries at FUH',
			'Learn why a caesarean section may be recommended, what preparation and recovery involve, and how to confirm C-section arrangements in Lodhran.',
		),
		'general-medicine-in-lodhran'     => array(
			'General Medicine', 'stethoscope', 0, 'draft',
			'Consultations for common illnesses and long-term conditions.',
			'<h2>Assessment and advice for everyday health concerns</h2>
<p>Fever, cough, digestive symptoms, weakness and long-term health conditions can affect daily life. A medical consultation helps a healthcare professional understand symptoms, review relevant history and decide whether investigations, treatment or specialist referral are needed.</p>
<ul><li>Fever or suspected infection.</li><li>Cough and respiratory symptoms.</li><li>Blood pressure or blood glucose concerns.</li><li>Digestive symptoms.</li><li>Persistent fatigue or weakness.</li><li>Follow-up for a diagnosed long-term condition.</li></ul>
<p>Severe chest pain, serious breathing difficulty, sudden weakness on one side, loss of consciousness, seizures or severe bleeding require immediate emergency assessment.</p>' . $confirm,
			'General Medical Services in Lodhran | Fareeha Umar Hospital',
			'Contact Fareeha Umar Hospital in Lodhran for general medical consultations, common illnesses, chronic health concerns and follow-up.',
		),
		'medical-laboratory-in-lodhran'   => array(
			'Laboratory', 'microscope', 0, 'draft',
			'Pathology laboratory and diagnostic support.',
			'<h2>Diagnostic information to support clinical decisions</h2>
<p>Laboratory investigations can help clinicians assess symptoms, identify or monitor certain conditions and review treatment progress.</p>
<h2>Before your test</h2>
<ul><li>Ask whether fasting or another preparation is required.</li><li>Bring the doctor’s request or prescription if applicable.</li><li>Tell the laboratory about relevant medicines or special circumstances.</li><li>Ask when and how the report will be available.</li></ul>
<p>Contact the laboratory to confirm the current test menu, sample collection timings, preparation instructions, charges and reporting time.</p>',
			'Medical Laboratory in Lodhran | Fareeha Umar Hospital',
			'Contact Fareeha Umar Hospital in Lodhran for information about pathology laboratory facilities, available tests, sample requirements and reporting.',
		),
		'blood-bank-in-lodhran'           => array(
			'Blood Bank', 'droplet', 0, 'draft',
			'Blood bank resources and transfusion support.',
			'<h2>Safe transfusion requires careful checks</h2>
<p>Blood or blood components may be required in some emergencies, operations, childbirth complications or blood disorders. A treating clinician determines whether transfusion is needed and which component is appropriate.</p>
<p>Contact the hospital to confirm whether the required blood group or component is available, what compatibility testing is needed and what arrangements apply. Blood transfusion follows screening, compatibility, documentation and clinical supervision requirements.</p>',
			'Blood Bank in Lodhran | Fareeha Umar Hospital',
			'Contact Fareeha Umar Hospital in Lodhran to enquire about blood bank resources, blood group availability and transfusion arrangements.',
		),
		'hospital-pharmacy-in-lodhran'    => array(
			'Pharmacy', 'pill', 0, 'draft',
			'Hospital pharmacy and safe medicine use.',
			'<h2>Supporting safe and informed medicine use</h2>
<p>Use medicines as directed by the prescribing healthcare professional and ask a qualified pharmacist or clinician if you are unsure about dosage, timing, storage or side effects.</p>
<ul><li>Do not share prescription medicines.</li><li>Tell your healthcare provider about allergies and other medicines you use.</li><li>Do not change or stop long-term treatment without medical advice.</li><li>Confirm current stock and prescription requirements before travelling.</li></ul>
<p>Contact the hospital to confirm current pharmacy hours and medicine availability.</p>',
			'Hospital Pharmacy in Lodhran | Fareeha Umar Hospital',
			'Contact Fareeha Umar Hospital in Lodhran for information about pharmacy services, medicine availability and safe use of prescribed medicines.',
		),
	);
}

/**
 * Copy a bundled image into the Media Library.
 *
 * @param string $file  File in assets/images.
 * @param string $title Title / alt text.
 * @return int Attachment ID or 0.
 */
function fuh_sideload_bundled( $file, $title ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$src = FUH_DIR . '/assets/images/' . $file;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	$tmp = wp_tempnam( $file );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $title );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	return $id;
}

/** Create a post unless one with the slug exists. Returns its ID. */
function fuh_ensure_post( $type, $slug, $args ) {
	$existing = get_page_by_path( $slug, OBJECT, $type );
	if ( $existing && $existing->post_type !== $type ) {
		$existing = null; // get_page_by_path() also matches attachments.
	}
	// WordPress creates a draft "Privacy Policy" on install: replace it with ours.
	if ( $existing && 'privacy-policy' === $slug && 'draft' === $existing->post_status ) {
		wp_update_post( array_merge( $args, array( 'ID' => $existing->ID, 'post_status' => 'publish' ) ) );
		return $existing->ID;
	}
	if ( $existing ) {
		return $existing->ID;
	}
	return (int) wp_insert_post(
		array_merge(
			array(
				'post_type'   => $type,
				'post_name'   => $slug,
				'post_status' => 'publish',
			),
			$args
		)
	);
}

function fuh_install_starter_content() {
	if ( get_option( 'fuh_starter_done' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	update_option( 'fuh_starter_done', FUH_VERSION );

	// Images.
	$img_hero    = fuh_sideload_bundled( 'hero-maternity-care.webp', 'Pregnancy ultrasound consultation at Fareeha Umar Hospital, Lodhran' );
	$img_consult = fuh_sideload_bundled( 'consultation.webp', 'Antenatal consultation at Fareeha Umar Hospital, Lodhran' );
	$img_doc     = fuh_sideload_bundled( 'dr-fareeha-umar.webp', 'Dr. Fareeha Umar' );

	// Pages.
	$ids = array();
	foreach ( fuh_starter_pages() as $slug => $p ) {
		list( $title, $template, $content, $seo_t, $seo_d ) = $p;
		$ids[ $slug ] = fuh_ensure_post( 'page', $slug, array( 'post_title' => $title, 'post_content' => fuh_blocks( $content ) ) );
		if ( $template ) {
			update_post_meta( $ids[ $slug ], '_wp_page_template', $template );
		}
		if ( $seo_t ) {
			update_post_meta( $ids[ $slug ], '_fuh_seo_title', $seo_t );
			update_post_meta( $ids[ $slug ], '_fuh_seo_desc', $seo_d );
		}
	}
	if ( $img_consult ) {
		set_post_thumbnail( $ids['about-us'], $img_consult );
	}

	// Gallery block with the bundled photos.
	$gallery = '';
	foreach ( array_filter( array( $img_hero, $img_consult, $img_doc ) ) as $att ) {
		$gallery .= '<!-- wp:image {"id":' . $att . ',"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="' . esc_url( wp_get_attachment_image_url( $att, 'large' ) ) . '" alt="' . esc_attr( get_post_meta( $att, '_wp_attachment_image_alt', true ) ) . '" class="wp-image-' . $att . '"/></figure><!-- /wp:image -->';
	}
	if ( $gallery ) {
		$gpost = get_post( $ids['gallery'] );
		wp_update_post(
			array(
				'ID'           => $ids['gallery'],
				'post_content' => $gpost->post_content . '<!-- wp:gallery {"linkTo":"none"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped">' . $gallery . '</figure><!-- /wp:gallery -->',
			)
		);
	}

	// Services.
	$order    = 0;
	$services = array();
	foreach ( fuh_starter_services() as $slug => $s ) {
		list( $title, $icon, $home, $status, $excerpt, $content, $seo_t, $seo_d ) = $s;
		$id = fuh_ensure_post(
			'fuh_service',
			$slug,
			array(
				'post_title'   => $title,
				'post_status'  => $status,
				'post_excerpt' => $excerpt,
				'post_content' => fuh_blocks( $content ),
				'menu_order'   => $order++,
			)
		);
		update_post_meta( $id, '_fuh_icon', $icon );
		update_post_meta( $id, '_fuh_home', $home ? '1' : '0' );
		update_post_meta( $id, '_fuh_seo_title', $seo_t );
		update_post_meta( $id, '_fuh_seo_desc', $seo_d );
		$services[ $slug ] = array( $id, $title, $home, $status );
	}

	// Leadership.
	$fareeha = fuh_ensure_post(
		'fuh_doctor',
		'dr-fareeha-umar',
		array(
			'post_title'   => 'Dr. Fareeha Umar',
			'post_content' => fuh_blocks( '<p>Dr. Fareeha Umar is the owner of Fareeha Umar Hospital &amp; Maternity Home, Lodhran, and leads its women’s health, gynaecology and maternity services.</p>' ),
			'menu_order'   => 0,
		)
	);
	$fields = array(
		'_fuh_role_label'  => 'Owner',
		'_fuh_designation' => 'Consultant Gynecologist & IVF Specialist',
		'_fuh_qualifications' => 'MBBS, FCPS (Gyn & Obs), CHPE',
		'_fuh_specialty'   => 'Gynecology & Obstetrics',
		'_fuh_timings'     => 'Daily, 12:00 PM – 03:00 PM & 04:00 PM – 10:00 PM',
		'_fuh_bookable'    => '1',
		'_fuh_leadership'  => '1',
	);
	foreach ( $fields as $k => $v ) {
		update_post_meta( $fareeha, $k, $v );
	}
	if ( $img_doc ) {
		set_post_thumbnail( $fareeha, $img_doc );
	}
	$umar = fuh_ensure_post(
		'fuh_doctor',
		'dr-umar-farooq',
		array(
			'post_title'   => 'Dr. Umar Farooq',
			'post_content' => fuh_blocks( '<p>Dr. Umar Farooq is the Managing Director of Fareeha Umar Hospital &amp; Maternity Home and oversees hospital management and operations.</p>' ),
			'menu_order'   => 1,
		)
	);
	update_post_meta( $umar, '_fuh_role_label', 'MD' );
	update_post_meta( $umar, '_fuh_designation', 'Managing Director' );
	update_post_meta( $umar, '_fuh_qualifications', 'MBBS, MD, MPH' );
	$img_umar = fuh_sideload_bundled( 'dr-umar-farooq.webp', 'Dr. Umar Farooq' );
	if ( $img_umar ) {
		set_post_thumbnail( $umar, $img_umar );
	}
	update_post_meta( $umar, '_fuh_leadership', '1' );
	update_post_meta( $umar, '_fuh_bookable', '0' );

	// Reading settings.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['health-articles'] );
	update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	update_option( 'blogdescription', fuh_mod( 'tagline' ) );

	// Menus.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu = wp_create_nav_menu( 'Primary' );
		if ( ! is_wp_error( $menu ) ) {
			wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => 'Home', 'menu-item-url' => home_url( '/' ), 'menu-item-type' => 'custom', 'menu-item-status' => 'publish' ) );
			foreach ( array( 'about-us' => 'About', 'services' => 'Services', 'doctors' => 'Doctors', 'appointment' => 'Appointment', 'contact-us' => 'Contact' ) as $slug => $label ) {
				$item = wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => $ids[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
				if ( 'services' === $slug && ! is_wp_error( $item ) ) {
					foreach ( $services as $s ) {
						if ( 'publish' === $s[3] ) {
							wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $s[1], 'menu-item-object' => 'fuh_service', 'menu-item-object-id' => $s[0], 'menu-item-type' => 'post_type', 'menu-item-parent-id' => $item, 'menu-item-status' => 'publish' ) );
						}
					}
				}
			}
			$locations['primary'] = $menu;
		}
	}
	if ( empty( $locations['footer'] ) ) {
		$menu = wp_create_nav_menu( 'Footer Quick Links' );
		if ( ! is_wp_error( $menu ) ) {
			wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => 'Home', 'menu-item-url' => home_url( '/' ), 'menu-item-type' => 'custom', 'menu-item-status' => 'publish' ) );
			foreach ( array( 'about-us', 'services', 'doctors', 'appointment', 'contact-us', 'frequently-asked-questions', 'gallery', 'health-articles' ) as $slug ) {
				$label = 'frequently-asked-questions' === $slug ? 'FAQs' : get_the_title( $ids[ $slug ] );
				wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => $ids[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
			}
			$locations['footer'] = $menu;
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fuh_install_starter_content' );

/** Flush rewrite rules once after activation so /services/… and /doctors/… resolve. */
add_action(
	'after_switch_theme',
	function () {
		fuh_register_post_types();
		flush_rewrite_rules();
	},
	5
);

/**
 * One-time update of content already saved in the database when OPD hours change.
 * Runs once per content version on the next admin page load.
 */
function fuh_upgrade_content() {
	if ( version_compare( get_option( 'fuh_content_version', '0' ), '1.2.3', '>=' ) ) {
		return;
	}
	$map   = array(
		'OPD runs Monday to Saturday, 3:00 PM to 10:00 PM. OPD is closed on Sunday. Emergency services remain available 24/7.' => 'OPD runs daily, 12:00 PM to 03:00 PM and 04:00 PM to 10:00 PM. Emergency services are available 24/7.',
		'OPD Monday to Saturday, 3 PM to 10 PM.'  => 'OPD daily, 12 PM to 3 PM and 4 PM to 10 PM.',
		'Monday – Saturday, 3:00 PM – 10:00 PM' => 'Daily, 12:00 PM – 03:00 PM & 04:00 PM – 10:00 PM',
	);
	$posts = get_posts(
		array(
			'post_type'   => array( 'page', 'post', 'fuh_service', 'fuh_doctor' ),
			'post_status' => 'any',
			'numberposts' => -1,
		)
	);
	foreach ( $posts as $p ) {
		$content = strtr( $p->post_content, $map );
		$excerpt = strtr( $p->post_excerpt, $map );
		if ( $content !== $p->post_content || $excerpt !== $p->post_excerpt ) {
			wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $content, 'post_excerpt' => $excerpt ) ) );
		}
		foreach ( array( '_fuh_seo_title', '_fuh_seo_desc', '_fuh_timings' ) as $key ) {
			$val = get_post_meta( $p->ID, $key, true );
			if ( is_string( $val ) && '' !== $val && strtr( $val, $map ) !== $val ) {
				update_post_meta( $p->ID, $key, wp_slash( strtr( $val, $map ) ) );
			}
		}
	}
	update_option( 'fuh_content_version', '1.2.3' );
}
add_action( 'admin_init', 'fuh_upgrade_content' );

/** One-time update (1.2.6, re-run 1.3.2 for Dr. Umar's MD degree): leadership details, Dr. Umar Farooq photo and PHC licence in saved content. */
function fuh_upgrade_content_126() {
	if ( version_compare( get_option( 'fuh_content_version', '0' ), '1.3.2', '>=' ) ) {
		return;
	}
	$meta = array(
		'dr-fareeha-umar' => array( '_fuh_role_label' => 'Owner', '_fuh_qualifications' => 'MBBS, FCPS (Gyn & Obs), CHPE', '_fuh_designation' => 'Consultant Gynecologist & IVF Specialist' ),
		'dr-umar-farooq'  => array( '_fuh_role_label' => 'MD', '_fuh_qualifications' => 'MBBS, MD, MPH', '_fuh_designation' => 'Managing Director' ),
	);
	foreach ( $meta as $slug => $fields ) {
		$doc = get_page_by_path( $slug, OBJECT, 'fuh_doctor' );
		if ( ! $doc ) {
			continue;
		}
		foreach ( $fields as $k => $v ) {
			update_post_meta( $doc->ID, $k, wp_slash( $v ) );
		}
		if ( 'dr-umar-farooq' === $slug && ! has_post_thumbnail( $doc ) ) {
			$img = fuh_sideload_bundled( 'dr-umar-farooq.webp', 'Dr. Umar Farooq' );
			if ( $img ) {
				set_post_thumbnail( $doc->ID, $img );
			}
		}
	}
	foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => -1 ) ) as $p ) {
		$content = str_replace( '[add PHC licence number]', 'RL No. 2062367060', $p->post_content );
		if ( $content !== $p->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $content ) ) );
		}
	}
	update_option( 'fuh_content_version', '1.3.2' );
}
add_action( 'admin_init', 'fuh_upgrade_content_126', 20 );

/** One-time update (1.4.2): "Book Appointment" becomes "Book An Appointment" in saved page and menu titles. */
function fuh_upgrade_content_142() {
	if ( version_compare( get_option( 'fuh_content_version', '0' ), '1.4.2', '>=' ) ) {
		return;
	}
	foreach ( get_posts( array( 'post_type' => array( 'page', 'nav_menu_item' ), 'post_status' => 'any', 'numberposts' => -1 ) ) as $p ) {
		if ( 'Book Appointment' === $p->post_title ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_title' => 'Book An Appointment' ) );
		}
	}
	update_option( 'fuh_content_version', '1.4.2' );
}
add_action( 'admin_init', 'fuh_upgrade_content_142', 30 );

/** One-time update (1.4.4): shorter SEO titles (under 60 characters) saved in page and service meta. */
function fuh_upgrade_content_144() {
	if ( version_compare( get_option( 'fuh_content_version', '0' ), '1.4.4', '>=' ) ) {
		return;
	}
	$map = array(
		'Gynaecologist in Lodhran | Women’s Health at Fareeha Umar Hospital' => 'Gynaecologist in Lodhran | Fareeha Umar Hospital',
		'Child Specialist in Lodhran | Pediatrics at Fareeha Umar Hospital' => 'Child Specialist in Lodhran | Fareeha Umar Hospital',
		'Urology in Lodhran | Kidney & Urinary Care at Fareeha Umar Hospital' => 'Urology in Lodhran | Kidney Care | Fareeha Umar Hospital',
		'Orthopaedics in Lodhran | Bone & Joint Care at Fareeha Umar Hospital' => 'Orthopaedics in Lodhran | Fareeha Umar Hospital',
		'ENT Specialist in Lodhran | Ear, Nose & Throat at Fareeha Umar Hospital' => 'ENT Specialist in Lodhran | Fareeha Umar Hospital',
		'Contact Fareeha Umar Hospital | Lodhran Hospital & Maternity Home' => 'Contact Fareeha Umar Hospital Lodhran | Phone & Address',
	);
	foreach ( get_posts( array( 'post_type' => array( 'page', 'fuh_service' ), 'post_status' => 'any', 'numberposts' => -1 ) ) as $p ) {
		$old = get_post_meta( $p->ID, '_fuh_seo_title', true );
		if ( isset( $map[ $old ] ) ) {
			update_post_meta( $p->ID, '_fuh_seo_title', wp_slash( $map[ $old ] ) );
		}
	}
	// Tell IndexNow about every public URL once.
	$urls = array( home_url( '/' ) );
	foreach ( get_posts( array( 'post_type' => array( 'page', 'post', 'fuh_service', 'fuh_doctor' ), 'post_status' => 'publish', 'numberposts' => -1 ) ) as $p ) {
		$urls[] = get_permalink( $p );
	}
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( function_exists( 'fuh_indexnow_key' ) && $host && ! in_array( $host, array( 'localhost', '127.0.0.1' ), true ) ) {
		$key = fuh_indexnow_key();
		wp_remote_post( 'https://api.indexnow.org/indexnow', array( 'timeout' => 5, 'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ), 'body' => wp_json_encode( array( 'host' => $host, 'key' => $key, 'keyLocation' => home_url( '/' . $key . '.txt' ), 'urlList' => array_values( array_unique( $urls ) ) ) ) ) );
	}
	update_option( 'fuh_content_version', '1.4.4' );
}
add_action( 'admin_init', 'fuh_upgrade_content_144', 40 );

/**
 * One-time update (1.5.0): confirmed facts from Kamran (2 Jan 2027) and Rank Math hand-over.
 * - Additional phone +92 333 6364995 when none is saved.
 * - Service "Peads" renamed "Child Specialist" (slug unchanged), also in menus.
 * - Laboratory, Blood Bank and Pharmacy pages published (hospital confirmed these services).
 * - With Rank Math active, the theme's SEO titles and descriptions are copied into empty Rank Math fields.
 */
function fuh_upgrade_content_150() {
	if ( version_compare( get_option( 'fuh_content_version', '0' ), '1.5.0', '>=' ) ) {
		return;
	}
	if ( '' === trim( (string) get_theme_mod( 'fuh_phone_secondary', '' ) ) ) {
		set_theme_mod( 'fuh_phone_secondary', '+92 333 6364995' );
	}
	foreach ( get_posts( array( 'post_type' => array( 'fuh_service', 'nav_menu_item' ), 'post_status' => 'any', 'numberposts' => -1 ) ) as $p ) {
		if ( 'Peads' === $p->post_title ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_title' => 'Child Specialist' ) );
		}
	}
	foreach ( array( 'medical-laboratory-in-lodhran', 'blood-bank-in-lodhran', 'hospital-pharmacy-in-lodhran' ) as $slug ) {
		$s = get_page_by_path( $slug, OBJECT, 'fuh_service' );
		if ( $s && 'draft' === $s->post_status ) {
			wp_update_post( array( 'ID' => $s->ID, 'post_status' => 'publish' ) );
		}
	}
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		foreach ( get_posts( array( 'post_type' => array( 'page', 'fuh_service', 'fuh_doctor' ), 'post_status' => 'publish', 'numberposts' => -1 ) ) as $p ) {
			$t = get_post_meta( $p->ID, '_fuh_seo_title', true );
			$d = get_post_meta( $p->ID, '_fuh_seo_desc', true );
			if ( $t && ! get_post_meta( $p->ID, 'rank_math_title', true ) ) {
				update_post_meta( $p->ID, 'rank_math_title', wp_slash( $t ) );
			}
			if ( $d && ! get_post_meta( $p->ID, 'rank_math_description', true ) ) {
				update_post_meta( $p->ID, 'rank_math_description', wp_slash( $d ) );
			}
		}
	}
	update_option( 'fuh_content_version', '1.5.0' );
}
add_action( 'admin_init', 'fuh_upgrade_content_150', 50 );

/** One-time update (1.5.1): with Rank Math, copy the theme's home page title and description into empty Rank Math fields. */
function fuh_upgrade_content_151() {
	if ( version_compare( get_option( 'fuh_content_version', '0' ), '1.5.1', '>=' ) ) {
		return;
	}
	$front = (int) get_option( 'page_on_front' );
	if ( $front && defined( 'RANK_MATH_VERSION' ) ) {
		if ( fuh_mod( 'seo_home_title' ) && ! get_post_meta( $front, 'rank_math_title', true ) ) {
			update_post_meta( $front, 'rank_math_title', wp_slash( fuh_mod( 'seo_home_title' ) ) );
		}
		if ( fuh_mod( 'seo_home_desc' ) && ! get_post_meta( $front, 'rank_math_description', true ) ) {
			update_post_meta( $front, 'rank_math_description', wp_slash( wp_strip_all_tags( fuh_mod( 'seo_home_desc' ) ) ) );
		}
	}
	update_option( 'fuh_content_version', '1.5.1' );
}
add_action( 'admin_init', 'fuh_upgrade_content_151', 60 );

/** One-time update (1.5.3): Dr. Fareeha Umar's qualifications now include CHPE (confirmed by Kamran, 2 Jan 2027). */
function fuh_upgrade_content_153() {
	if ( version_compare( get_option( 'fuh_content_version', '0' ), '1.5.3', '>=' ) ) {
		return;
	}
	$doc = get_page_by_path( 'dr-fareeha-umar', OBJECT, 'fuh_doctor' );
	if ( $doc ) {
		$q = (string) get_post_meta( $doc->ID, '_fuh_qualifications', true );
		if ( false === strpos( $q, 'CHPE' ) ) {
			update_post_meta( $doc->ID, '_fuh_qualifications', wp_slash( '' === $q ? 'MBBS, FCPS (Gyn & Obs), CHPE' : $q . ', CHPE' ) );
		}
		foreach ( array( 'rank_math_description', '_fuh_seo_desc' ) as $key ) {
			$v = (string) get_post_meta( $doc->ID, $key, true );
			if ( $v && false !== strpos( $v, 'FCPS (Gyn & Obs)' ) && false === strpos( $v, 'CHPE' ) ) {
				update_post_meta( $doc->ID, $key, wp_slash( str_replace( 'FCPS (Gyn & Obs)', 'FCPS (Gyn & Obs), CHPE', $v ) ) );
			}
		}
		if ( false !== strpos( $doc->post_content, 'FCPS (Gyn &amp; Obs)' ) && false === strpos( $doc->post_content, 'CHPE' ) ) {
			wp_update_post( array( 'ID' => $doc->ID, 'post_content' => str_replace( 'FCPS (Gyn &amp; Obs)', 'FCPS (Gyn &amp; Obs), CHPE', $doc->post_content ) ) );
		}
	}
	update_option( 'fuh_content_version', '1.5.3' );
}
add_action( 'admin_init', 'fuh_upgrade_content_153', 70 );
