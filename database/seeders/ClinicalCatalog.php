<?php

namespace Database\Seeders;

/**
 * Static catalog of departments, doctors, and duty patterns for ShifaCore HMS.
 * Shift keys: morning | afternoon | evening | morning_evening | afternoon_evening
 */
class ClinicalCatalog
{
    public static function departments(): array
    {
        return [
            ['name' => 'Cardiology', 'code' => 'CARD', 'icon' => 'fa-heart-pulse', 'description' => 'Heart and vascular care including ECG, echocardiography, and interventional cardiology.', 'sort_order' => 1],
            ['name' => 'Neurology', 'code' => 'NEUR', 'icon' => 'fa-brain', 'description' => 'Stroke, epilepsy, headache, and neuromuscular disorder clinics.', 'sort_order' => 2],
            ['name' => 'Orthopedics', 'code' => 'ORTH', 'icon' => 'fa-bone', 'description' => 'Fracture care, joint replacement, sports injuries, and rehabilitation.', 'sort_order' => 3],
            ['name' => 'Dermatology', 'code' => 'DERM', 'icon' => 'fa-hand-dots', 'description' => 'Skin, hair, and nail disorders with procedural dermatology support.', 'sort_order' => 4],
            ['name' => 'Pediatrics', 'code' => 'PEDS', 'icon' => 'fa-child', 'description' => 'Child health, vaccination guidance, and paediatric illness management.', 'sort_order' => 5],
            ['name' => 'Gynecology & Obs', 'code' => 'GYNE', 'icon' => 'fa-person-pregnant', 'description' => 'Antenatal clinics, women health, and maternity pathways.', 'sort_order' => 6],
            ['name' => 'Dentistry', 'code' => 'DENT', 'icon' => 'fa-tooth', 'description' => 'General dentistry, endodontics, and oral surgery consultations.', 'sort_order' => 7],
            ['name' => 'Ophthalmology', 'code' => 'OPTH', 'icon' => 'fa-eye', 'description' => 'Vision care, cataract assessment, and medical retina clinics.', 'sort_order' => 8],
            ['name' => 'General Medicine', 'code' => 'GENM', 'icon' => 'fa-user-doctor', 'description' => 'Internal medicine for diabetes, infections, and chronic disease.', 'sort_order' => 9],
            ['name' => 'ENT', 'code' => 'ENT', 'icon' => 'fa-ear-listen', 'description' => 'Ear, nose, and throat disorders with audiology-linked clinics.', 'sort_order' => 10],
        ];
    }

    /**
     * @return list<array{
     *   name:string,email:string,phone:string,department:string,specialization:string,
     *   qualification:string,fee:float,experience:int,biography:string,days:list<string>,
     *   shift:string,slot_mins:int,demo?:bool
     * }>
     */
    public static function doctors(): array
    {
        return [
            // Cardiology
            [
                'name' => 'Dr. Sadia Qureshi', 'email' => 'sadia@shifacore.pk', 'phone' => '+92 301 5554433',
                'department' => 'CARD', 'specialization' => 'Senior Consultant Cardiologist',
                'qualification' => 'MBBS, FCPS (Cardiology)', 'fee' => 2000, 'experience' => 15,
                'biography' => 'Interventional cardiologist with expertise in coronary artery disease and heart failure clinics.',
                'days' => ['Monday', 'Wednesday', 'Friday'], 'shift' => 'morning_evening', 'slot_mins' => 15, 'demo' => true,
            ],
            [
                'name' => 'Dr. Imran Malik', 'email' => 'imran.malik@shifacore.pk', 'phone' => '+92 301 7001001',
                'department' => 'CARD', 'specialization' => 'Consultant Interventional Cardiologist',
                'qualification' => 'MBBS, FCPS, Fellowship (Interventional Cardiology)', 'fee' => 2500, 'experience' => 12,
                'biography' => 'Focuses on angioplasty, stenting, and acute coronary syndrome pathways.',
                'days' => ['Tuesday', 'Thursday', 'Saturday'], 'shift' => 'afternoon', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Hina Shahid', 'email' => 'hina.shahid@shifacore.pk', 'phone' => '+92 301 7001002',
                'department' => 'CARD', 'specialization' => 'Consultant Cardiologist',
                'qualification' => 'MBBS, MD (Cardiology)', 'fee' => 1800, 'experience' => 9,
                'biography' => 'Special interest in preventive cardiology, hypertension, and echocardiography.',
                'days' => ['Monday', 'Tuesday', 'Thursday'], 'shift' => 'evening', 'slot_mins' => 15,
            ],
            [
                'name' => 'Dr. Faisal Nadeem', 'email' => 'faisal.nadeem@shifacore.pk', 'phone' => '+92 301 7001003',
                'department' => 'CARD', 'specialization' => 'Consultant Electrophysiologist',
                'qualification' => 'MBBS, FCPS (Cardiology), Dip. Electrophysiology', 'fee' => 2800, 'experience' => 11,
                'biography' => 'Manages arrhythmias, pacemaker follow-ups, and syncope evaluation.',
                'days' => ['Wednesday', 'Friday', 'Saturday'], 'shift' => 'morning', 'slot_mins' => 20,
            ],

            // Neurology
            [
                'name' => 'Dr. Saima Rauf', 'email' => 'saima.rauf@shifacore.pk', 'phone' => '+92 302 7002001',
                'department' => 'NEUR', 'specialization' => 'Consultant Neurologist',
                'qualification' => 'MBBS, FCPS (Neurology)', 'fee' => 2200, 'experience' => 14,
                'biography' => 'Experienced in stroke care, epilepsy, and headache disorders.',
                'days' => ['Monday', 'Wednesday', 'Friday'], 'shift' => 'morning', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Adeel Khan', 'email' => 'adeel.khan@shifacore.pk', 'phone' => '+92 302 7002002',
                'department' => 'NEUR', 'specialization' => 'Consultant Neurologist',
                'qualification' => 'MBBS, MD (Neurology)', 'fee' => 2000, 'experience' => 10,
                'biography' => 'Provides clinics for Parkinson disease, neuropathy, and multiple sclerosis.',
                'days' => ['Tuesday', 'Thursday'], 'shift' => 'afternoon_evening', 'slot_mins' => 15,
            ],
            [
                'name' => 'Dr. Mehreen Aziz', 'email' => 'mehreen.aziz@shifacore.pk', 'phone' => '+92 302 7002003',
                'department' => 'NEUR', 'specialization' => 'Consultant Pediatric Neurologist',
                'qualification' => 'MBBS, FCPS (Neurology), Fellowship (Paediatric Neurology)', 'fee' => 2400, 'experience' => 8,
                'biography' => 'Child neurology clinics covering seizures, developmental delay, and migraine.',
                'days' => ['Monday', 'Thursday', 'Saturday'], 'shift' => 'evening', 'slot_mins' => 20,
            ],

            // Orthopedics
            [
                'name' => 'Dr. Kamran Raza', 'email' => 'kamran@shifacore.pk', 'phone' => '+92 302 4443322',
                'department' => 'ORTH', 'specialization' => 'Orthopedic Surgeon',
                'qualification' => 'MBBS, FRCS (Ortho)', 'fee' => 2500, 'experience' => 12,
                'biography' => 'Specialized in joint replacement and trauma surgery.',
                'days' => ['Tuesday', 'Thursday', 'Saturday'], 'shift' => 'morning_evening', 'slot_mins' => 15, 'demo' => true,
            ],
            [
                'name' => 'Dr. Nadia Irfan', 'email' => 'nadia.irfan@shifacore.pk', 'phone' => '+92 303 7003001',
                'department' => 'ORTH', 'specialization' => 'Consultant Orthopedic Surgeon',
                'qualification' => 'MBBS, FCPS (Orthopedics)', 'fee' => 2200, 'experience' => 9,
                'biography' => 'Focus on sports injuries, ligament reconstruction, and fracture clinics.',
                'days' => ['Monday', 'Wednesday', 'Friday'], 'shift' => 'afternoon', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Usman Ghani', 'email' => 'usman.ghani@shifacore.pk', 'phone' => '+92 303 7003002',
                'department' => 'ORTH', 'specialization' => 'Consultant Spine Surgeon',
                'qualification' => 'MBBS, FCPS, Fellowship (Spine)', 'fee' => 3000, 'experience' => 13,
                'biography' => 'Manages degenerative spine disease, disc pathology, and post-trauma spine care.',
                'days' => ['Tuesday', 'Friday'], 'shift' => 'morning', 'slot_mins' => 30,
            ],
            [
                'name' => 'Dr. Rabia Latif', 'email' => 'rabia.latif@shifacore.pk', 'phone' => '+92 303 7003003',
                'department' => 'ORTH', 'specialization' => 'Consultant Orthopedic Surgeon',
                'qualification' => 'MBBS, MS (Orthopedics)', 'fee' => 2000, 'experience' => 7,
                'biography' => 'General orthopedics with interest in paediatric fractures and musculoskeletal pain.',
                'days' => ['Wednesday', 'Thursday', 'Saturday'], 'shift' => 'evening', 'slot_mins' => 15,
            ],

            // Dermatology
            [
                'name' => 'Dr. Farah Javed', 'email' => 'farah.javed@shifacore.pk', 'phone' => '+92 304 7004001',
                'department' => 'DERM', 'specialization' => 'Consultant Dermatologist',
                'qualification' => 'MBBS, FCPS (Dermatology)', 'fee' => 1800, 'experience' => 11,
                'biography' => 'Medical dermatology covering acne, eczema, psoriasis, and cosmetic procedures.',
                'days' => ['Monday', 'Tuesday', 'Thursday'], 'shift' => 'morning', 'slot_mins' => 15,
            ],
            [
                'name' => 'Dr. Omar Sheikh', 'email' => 'omar.sheikh@shifacore.pk', 'phone' => '+92 304 7004002',
                'department' => 'DERM', 'specialization' => 'Consultant Dermatologist',
                'qualification' => 'MBBS, MD (Dermatology)', 'fee' => 1600, 'experience' => 8,
                'biography' => 'Interest in laser dermatology, pigmentary disorders, and hair loss clinics.',
                'days' => ['Wednesday', 'Friday', 'Saturday'], 'shift' => 'afternoon', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Sana Qadir', 'email' => 'sana.qadir@shifacore.pk', 'phone' => '+92 304 7004003',
                'department' => 'DERM', 'specialization' => 'Consultant Dermatologist & Aesthetic Physician',
                'qualification' => 'MBBS, Dip. Dermatology', 'fee' => 2000, 'experience' => 6,
                'biography' => 'Provides clinical and aesthetic dermatology with procedure-based consultations.',
                'days' => ['Monday', 'Thursday', 'Friday'], 'shift' => 'evening', 'slot_mins' => 15,
            ],

            // Pediatrics
            [
                'name' => 'Dr. Asma Naseer', 'email' => 'asma.naseer@shifacore.pk', 'phone' => '+92 305 7005001',
                'department' => 'PEDS', 'specialization' => 'Consultant Pediatrician',
                'qualification' => 'MBBS, FCPS (Pediatrics)', 'fee' => 1500, 'experience' => 12,
                'biography' => 'General paediatrics, growth monitoring, and childhood infection management.',
                'days' => ['Monday', 'Wednesday', 'Friday', 'Saturday'], 'shift' => 'morning', 'slot_mins' => 15,
            ],
            [
                'name' => 'Dr. Haroon Iqbal', 'email' => 'haroon.iqbal@shifacore.pk', 'phone' => '+92 305 7005002',
                'department' => 'PEDS', 'specialization' => 'Consultant Pediatrician',
                'qualification' => 'MBBS, MCPS, MD (Pediatrics)', 'fee' => 1600, 'experience' => 9,
                'biography' => 'Special interest in paediatric asthma, allergy, and neonatal follow-up.',
                'days' => ['Tuesday', 'Thursday'], 'shift' => 'afternoon_evening', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Lubna Saeed', 'email' => 'lubna.saeed@shifacore.pk', 'phone' => '+92 305 7005003',
                'department' => 'PEDS', 'specialization' => 'Consultant Neonatologist',
                'qualification' => 'MBBS, FCPS (Pediatrics), Fellowship (Neonatology)', 'fee' => 2200, 'experience' => 10,
                'biography' => 'Supports newborn care pathways and high-risk infant clinics.',
                'days' => ['Monday', 'Wednesday', 'Saturday'], 'shift' => 'evening', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Danish Akhtar', 'email' => 'danish.akhtar@shifacore.pk', 'phone' => '+92 305 7005004',
                'department' => 'PEDS', 'specialization' => 'Consultant Pediatrician',
                'qualification' => 'MBBS, DCH, FCPS', 'fee' => 1400, 'experience' => 7,
                'biography' => 'Child wellness, vaccination counselling, and common paediatric OPD conditions.',
                'days' => ['Tuesday', 'Friday', 'Saturday'], 'shift' => 'morning', 'slot_mins' => 15,
            ],

            // Gynecology
            [
                'name' => 'Dr. Shazia Anwar', 'email' => 'shazia.anwar@shifacore.pk', 'phone' => '+92 306 7006001',
                'department' => 'GYNE', 'specialization' => 'Consultant Gynecologist',
                'qualification' => 'MBBS, FCPS (Gynecology & Obstetrics)', 'fee' => 2000, 'experience' => 16,
                'biography' => 'Antenatal care, high-risk pregnancy, and gynecological surgery pathways.',
                'days' => ['Monday', 'Wednesday', 'Friday'], 'shift' => 'morning_evening', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Amna Tariq', 'email' => 'amna.tariq@shifacore.pk', 'phone' => '+92 306 7006002',
                'department' => 'GYNE', 'specialization' => 'Consultant Obstetrician',
                'qualification' => 'MBBS, MRCOG', 'fee' => 2500, 'experience' => 11,
                'biography' => 'Labour room pathways, infertility workups, and reproductive health clinics.',
                'days' => ['Tuesday', 'Thursday', 'Saturday'], 'shift' => 'afternoon', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Nida Bukhari', 'email' => 'nida.bukhari@shifacore.pk', 'phone' => '+92 306 7006003',
                'department' => 'GYNE', 'specialization' => 'Consultant Gynecologist',
                'qualification' => 'MBBS, MCPS, FCPS', 'fee' => 1800, 'experience' => 8,
                'biography' => 'Women wellness, PCOS management, and menstrual disorder clinics.',
                'days' => ['Monday', 'Tuesday', 'Thursday'], 'shift' => 'evening', 'slot_mins' => 15,
            ],

            // Dentistry
            [
                'name' => 'Dr. Bilal Hashmi', 'email' => 'bilal.hashmi@shifacore.pk', 'phone' => '+92 307 7007001',
                'department' => 'DENT', 'specialization' => 'Consultant Dental Surgeon',
                'qualification' => 'BDS, FCPS (Oral & Maxillofacial Surgery)', 'fee' => 1500, 'experience' => 10,
                'biography' => 'Oral surgery, wisdom tooth extraction, and dental trauma care.',
                'days' => ['Monday', 'Wednesday', 'Friday'], 'shift' => 'morning', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Ayesha Noor', 'email' => 'ayesha.noor@shifacore.pk', 'phone' => '+92 307 7007002',
                'department' => 'DENT', 'specialization' => 'Consultant Endodontist',
                'qualification' => 'BDS, MDS (Endodontics)', 'fee' => 1800, 'experience' => 7,
                'biography' => 'Root canal therapy, restorative dentistry, and smile rehabilitation.',
                'days' => ['Tuesday', 'Thursday', 'Saturday'], 'shift' => 'afternoon', 'slot_mins' => 30,
            ],
            [
                'name' => 'Dr. Hamza Siddique', 'email' => 'hamza.siddique@shifacore.pk', 'phone' => '+92 307 7007003',
                'department' => 'DENT', 'specialization' => 'Consultant Orthodontist',
                'qualification' => 'BDS, FCPS (Orthodontics)', 'fee' => 2200, 'experience' => 9,
                'biography' => 'Braces, aligners, and bite correction consultations.',
                'days' => ['Monday', 'Friday', 'Saturday'], 'shift' => 'evening', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Maham Rizwan', 'email' => 'maham.rizwan@shifacore.pk', 'phone' => '+92 307 7007004',
                'department' => 'DENT', 'specialization' => 'General Dentist',
                'qualification' => 'BDS', 'fee' => 1200, 'experience' => 5,
                'biography' => 'Routine dental checkups, scaling, fillings, and preventive dentistry.',
                'days' => ['Tuesday', 'Wednesday', 'Thursday'], 'shift' => 'morning_evening', 'slot_mins' => 15,
            ],

            // Ophthalmology
            [
                'name' => 'Dr. Khalid Mehmood', 'email' => 'khalid.mehmood@shifacore.pk', 'phone' => '+92 308 7008001',
                'department' => 'OPTH', 'specialization' => 'Consultant Ophthalmologist',
                'qualification' => 'MBBS, FCPS (Ophthalmology)', 'fee' => 2000, 'experience' => 15,
                'biography' => 'Cataract assessment, glaucoma screening, and general eye clinics.',
                'days' => ['Monday', 'Wednesday', 'Friday'], 'shift' => 'morning', 'slot_mins' => 15,
            ],
            [
                'name' => 'Dr. Sara Yousaf', 'email' => 'sara.yousaf@shifacore.pk', 'phone' => '+92 308 7008002',
                'department' => 'OPTH', 'specialization' => 'Consultant Retina Specialist',
                'qualification' => 'MBBS, FCPS, Fellowship (Vitreoretina)', 'fee' => 2800, 'experience' => 10,
                'biography' => 'Medical retina, diabetic eye disease, and vitreoretinal consultations.',
                'days' => ['Tuesday', 'Thursday'], 'shift' => 'afternoon', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Waqas Anjum', 'email' => 'waqas.anjum@shifacore.pk', 'phone' => '+92 308 7008003',
                'department' => 'OPTH', 'specialization' => 'Consultant Ophthalmologist',
                'qualification' => 'MBBS, DOMS, FCPS', 'fee' => 1800, 'experience' => 8,
                'biography' => 'Refractive errors, dry eye disease, and peri-operative cataract counselling.',
                'days' => ['Wednesday', 'Friday', 'Saturday'], 'shift' => 'evening', 'slot_mins' => 15,
            ],

            // General Medicine
            [
                'name' => 'Dr. Zainab Hussain', 'email' => 'zainab.hussain@shifacore.pk', 'phone' => '+92 309 7009001',
                'department' => 'GENM', 'specialization' => 'Consultant Physician',
                'qualification' => 'MBBS, FCPS (Medicine)', 'fee' => 1600, 'experience' => 13,
                'biography' => 'Diabetes, hypertension, thyroid disorders, and multi-system medicine.',
                'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'shift' => 'morning', 'slot_mins' => 15,
            ],
            [
                'name' => 'Dr. Tariq Bashir', 'email' => 'tariq.bashir@shifacore.pk', 'phone' => '+92 309 7009002',
                'department' => 'GENM', 'specialization' => 'Consultant Internist',
                'qualification' => 'MBBS, MD (Internal Medicine)', 'fee' => 1700, 'experience' => 11,
                'biography' => 'Infectious diseases, respiratory medicine, and chronic disease optimization.',
                'days' => ['Monday', 'Wednesday', 'Friday'], 'shift' => 'afternoon_evening', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Iqra Munir', 'email' => 'iqra.munir@shifacore.pk', 'phone' => '+92 309 7009003',
                'department' => 'GENM', 'specialization' => 'Consultant Physician',
                'qualification' => 'MBBS, MCPS, FCPS', 'fee' => 1500, 'experience' => 7,
                'biography' => 'General medical OPD with focus on preventive health and metabolic syndrome.',
                'days' => ['Tuesday', 'Thursday', 'Saturday'], 'shift' => 'evening', 'slot_mins' => 15,
            ],
            [
                'name' => 'Dr. Junaid Akram', 'email' => 'junaid.akram@shifacore.pk', 'phone' => '+92 309 7009004',
                'department' => 'GENM', 'specialization' => 'Consultant Diabetologist',
                'qualification' => 'MBBS, Dip. Diabetology, FCPS', 'fee' => 1900, 'experience' => 9,
                'biography' => 'Comprehensive diabetes clinics including insulin titration and complication screening.',
                'days' => ['Monday', 'Thursday', 'Saturday'], 'shift' => 'afternoon', 'slot_mins' => 20,
            ],

            // ENT
            [
                'name' => 'Dr. Rehan Abbas', 'email' => 'rehan.abbas@shifacore.pk', 'phone' => '+92 310 7010001',
                'department' => 'ENT', 'specialization' => 'Consultant ENT Surgeon',
                'qualification' => 'MBBS, FCPS (ENT)', 'fee' => 1800, 'experience' => 12,
                'biography' => 'Sinus disease, tonsil/adenoid pathways, and general ENT surgery clinics.',
                'days' => ['Monday', 'Wednesday', 'Friday'], 'shift' => 'morning', 'slot_mins' => 15,
            ],
            [
                'name' => 'Dr. Hira Chaudhry', 'email' => 'hira.chaudhry@shifacore.pk', 'phone' => '+92 310 7010002',
                'department' => 'ENT', 'specialization' => 'Consultant ENT Specialist',
                'qualification' => 'MBBS, DLO, FCPS', 'fee' => 1600, 'experience' => 8,
                'biography' => 'Allergy, hearing assessment coordination, and voice disorders.',
                'days' => ['Tuesday', 'Thursday', 'Saturday'], 'shift' => 'afternoon', 'slot_mins' => 20,
            ],
            [
                'name' => 'Dr. Saad Qureshi', 'email' => 'saad.qureshi@shifacore.pk', 'phone' => '+92 310 7010003',
                'department' => 'ENT', 'specialization' => 'Consultant ENT & Head Neck Surgeon',
                'qualification' => 'MBBS, FCPS, Fellowship (Head & Neck)', 'fee' => 2400, 'experience' => 10,
                'biography' => 'Complex ENT and head-neck consultations with peri-operative counselling.',
                'days' => ['Monday', 'Thursday'], 'shift' => 'evening', 'slot_mins' => 30,
            ],
            [
                'name' => 'Dr. Mahnoor Adeel', 'email' => 'mahnoor.adeel@shifacore.pk', 'phone' => '+92 310 7010004',
                'department' => 'ENT', 'specialization' => 'Consultant ENT Specialist',
                'qualification' => 'MBBS, MCPS (ENT)', 'fee' => 1400, 'experience' => 6,
                'biography' => 'Pediatric ENT, ear infections, and nasal obstruction clinics.',
                'days' => ['Wednesday', 'Friday', 'Saturday'], 'shift' => 'morning_evening', 'slot_mins' => 15,
            ],
        ];
    }

    /**
     * @return list<array{start:string,end:string}>
     */
    public static function shiftBlocks(string $shift): array
    {
        return match ($shift) {
            'morning' => [
                ['start' => '09:00:00', 'end' => '13:00:00'],
            ],
            'afternoon' => [
                ['start' => '14:00:00', 'end' => '17:00:00'],
            ],
            'evening' => [
                ['start' => '17:00:00', 'end' => '21:00:00'],
            ],
            'afternoon_evening' => [
                ['start' => '14:00:00', 'end' => '16:30:00'],
                ['start' => '18:00:00', 'end' => '21:00:00'],
            ],
            'morning_evening' => [
                ['start' => '09:00:00', 'end' => '12:30:00'],
                ['start' => '16:00:00', 'end' => '19:30:00'],
            ],
            default => [
                ['start' => '09:00:00', 'end' => '13:00:00'],
            ],
        };
    }

    public static function shiftLabel(string $shift): string
    {
        return match ($shift) {
            'morning' => 'Morning (09:00–13:00)',
            'afternoon' => 'Afternoon (14:00–17:00)',
            'evening' => 'Evening (17:00–21:00)',
            'afternoon_evening' => 'Afternoon & Evening',
            'morning_evening' => 'Morning & Evening',
            default => 'As per schedule',
        };
    }

    /**
     * Build unique education / experience / language profile details for a catalog doctor.
     *
     * @param  array<string, mixed>  $row
     * @return array{educations:list<array<string,mixed>>,certifications:list<string>,work_experiences:list<array<string,mixed>>,languages:list<string>}
     */
    public static function profileDetails(array $row): array
    {
        $years = (int) ($row['experience'] ?? 8);
        $currentYear = (int) date('Y');
        $gradYear = $currentYear - $years - 5;
        $fcpsYear = $gradYear + 5;
        $isDental = ($row['department'] ?? '') === 'DENT';
        $primaryDegree = $isDental ? 'BDS' : 'MBBS';
        $colleges = [
            'King Edward Medical University, Lahore',
            'Allama Iqbal Medical College, Lahore',
            'Aga Khan University, Karachi',
            'Dow University of Health Sciences, Karachi',
            'Fatima Jinnah Medical University, Lahore',
            'Nishtar Medical University, Multan',
            'Services Institute of Medical Sciences, Lahore',
            'Quaid-e-Azam Medical College, Bahawalpur',
        ];
        $hospitals = [
            'Mayo Hospital, Lahore',
            'Services Hospital, Lahore',
            'Jinnah Hospital, Lahore',
            'Pakistan Institute of Medical Sciences, Islamabad',
            'Aga Khan University Hospital, Karachi',
            'Combined Military Hospital, Lahore',
            'Lahore General Hospital',
            'Sheikh Zayed Hospital, Lahore',
        ];

        $seed = abs(crc32((string) ($row['email'] ?? $row['name'] ?? 'doctor')));
        $college = $colleges[$seed % count($colleges)];
        $prevHospital = $hospitals[$seed % count($hospitals)];
        $secondHospital = $hospitals[($seed + 3) % count($hospitals)];

        $parts = array_values(array_filter(array_map('trim', explode(',', (string) ($row['qualification'] ?? '')))));
        $educations = [
            [
                'degree' => $parts[0] ?? $primaryDegree,
                'institution' => $college,
                'year' => $gradYear,
            ],
        ];

        foreach (array_slice($parts, 1) as $i => $degree) {
            $educations[] = [
                'degree' => $degree,
                'institution' => $i === 0 ? 'College of Physicians and Surgeons Pakistan' : 'Postgraduate Medical Institute, Lahore',
                'year' => min($currentYear - 1, $fcpsYear + ($i * 2)),
            ];
        }

        $certifications = array_values(array_unique(array_filter([
            $parts[1] ?? null,
            $isDental ? 'Pakistan Medical & Dental Council License' : 'Pakistan Medical Commission License',
            'BLS / ACLS Certification',
            ($seed % 2 === 0) ? 'Advanced Clinical Skills Workshop' : 'Infection Control & Patient Safety Certificate',
        ])));

        $startPrev = $gradYear + 1;
        $endPrev = $startPrev + max(2, (int) floor($years / 3));
        $startSecond = $endPrev;
        $endSecond = min($currentYear - 1, $startSecond + max(2, (int) floor($years / 3)));

        $work = [
            [
                'position' => 'Resident Medical Officer',
                'hospital' => $prevHospital,
                'from' => (string) $startPrev,
                'to' => (string) $endPrev,
            ],
            [
                'position' => 'Senior Registrar',
                'hospital' => $secondHospital,
                'from' => (string) $startSecond,
                'to' => (string) $endSecond,
            ],
            [
                'position' => $row['specialization'] ?? 'Consultant',
                'hospital' => 'ShifaCore Hospital, Lahore',
                'from' => (string) $endSecond,
                'to' => 'Present',
            ],
        ];

        $languageSets = [
            ['Urdu', 'English'],
            ['Urdu', 'English', 'Punjabi'],
            ['Urdu', 'English', 'Arabic'],
            ['Urdu', 'English', 'Sindhi'],
        ];

        return [
            'educations' => $educations,
            'certifications' => $certifications,
            'work_experiences' => $work,
            'languages' => $languageSets[$seed % count($languageSets)],
        ];
    }
}
