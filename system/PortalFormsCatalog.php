<?php
/**
 * Care That Feels Like Home — Official Portal Forms, Policies, MAR & Training Catalogs
 * Exact structured definitions derived from the 6 agency documents in assets/media/documents/portal/
 */

/**
 * Single source of truth for the active Policies & Procedures Manual version key.
 * Incrementing this key preserves prior acceptance audit rows while prompting staff to accept updated policies.
 */
function portal_current_policy_version(): string
{
    return '1.1';
}

/**
 * Registry of the 6 official agency PDF documents (served strictly through authenticated portal/document.php)
 */
function portal_official_documents(): array
{
    return [
        'policies' => [
            'filename'    => 'CTFLH - POLICIES AND PROCEDURES.pdf',
            'title'       => 'CTFLH Policies and Procedures Manual (Approved & Signed • 51 Policies)',
            'short_title' => 'Policies & Procedures Manual',
            'pages'       => 188,
            'ref_code'    => 'Provider ID 1496785 • Signed Nov 26, 2026 • 51 Policies + EVV Appendices',
            'roles'       => ['caregiver', 'admin'],
        ],
        'compliance_agreement' => [
            'filename'    => 'EMPLOYEE POLICY ACKNOWLEDGEMENT AND COMPLIANCE AGREEMENT.pdf',
            'title'       => 'Employee Policy Acknowledgement & Compliance Agreement',
            'short_title' => 'Compliance Agreement (CTFH-HR-FORM-001)',
            'pages'       => 7,
            'ref_code'    => 'CTFH-HR-FORM-001 • Version 1.0',
            'roles'       => ['caregiver', 'admin'],
        ],
        'client_forms' => [
            'filename'    => 'CTFLH - Client File Forms.pdf',
            'title'       => 'CTFLH Client / Participant File Forms Packet',
            'short_title' => 'Client File Forms (29 Forms)',
            'pages'       => 30,
            'ref_code'    => 'CTFLH Client File Forms • 01-A to AG-01',
            'roles'       => ['client', 'caregiver', 'admin'],
        ],
        'staff_forms' => [
            'filename'    => 'CTFLH - Staff Individual Forms.pdf',
            'title'       => 'CTFLH Staff Individual Personnel File Forms Packet',
            'short_title' => 'Staff Individual Forms (35 Forms)',
            'pages'       => 36,
            'ref_code'    => 'CTFLH Staff File Forms • FORM 00.01–12.01',
            'roles'       => ['caregiver', 'admin'],
        ],
        'mar_training' => [
            'filename'    => 'CTFLH - MAR and Caregiver Training.pdf',
            'title'       => 'CTFLH Daily MAR & Caregiver Training Packet',
            'short_title' => 'MAR & Caregiver Training (CTFLH-MAR-01)',
            'pages'       => 6,
            'ref_code'    => 'CTFLH-MAR-01 • Daily MAR & Competency',
            'roles'       => ['caregiver', 'admin'],
        ],
        'med_training' => [
            'filename'    => 'MOD-.06-Medication-Training.pdf',
            'title'       => 'NDCPD Medication Training Manual (Module 06)',
            'short_title' => 'Medication Training Manual (NDCPD)',
            'pages'       => 96,
            'ref_code'    => 'NDCPD Minot State University • March 2016',
            'roles'       => ['caregiver', 'admin'],
        ],
    ];
}

/**
 * Policies & Procedures Manual (5 Parts, 51 Policies + EVV Appendices A–C, 188 Pages)
 */
function portal_policies_manual_catalog(): array
{
    return [
        'version'          => portal_current_policy_version(),
        'version_label'    => 'Version 1.1 (Signed & Approved Nov 26, 2026 • 51 Policies)',
        'pages'            => 188,
        'provider_id'      => '1496785',
        'address'          => '311 E Thayer #122, Bismarck, ND, United States, 58501',
        'phone'            => '701-934-4903',
        'email'            => 'info@carethatfeelslikehome.com',
        'effective_date'   => 'November 23, 2026',
        'approved_date'    => 'November 26, 2026',
        'review_date'      => 'December 22, 2027',
        'administrator'    => 'Abdul Rahman Dauda',
        'compliance_lead'  => 'Dr. Adeyinka Adejugbe',
        'parts' => [
            [
                'part'     => 'Part 1',
                'title'    => 'Governance, Fraud Prevention, Critical Incidents, Screening and Supervision',
                'pages'    => 'pp. 7–30',
                'icon'     => 'fa-shield-halved',
                'policies' => [
                    ['num' => 1, 'code' => 'CTFH-CP-001',  'page' => 8,  'title' => 'Compliance Program', 'summary' => 'Establishes Care That Feels Like Home\'s compliance structure under North Dakota HHS, Medicaid, QSP provider agreement, and federal requirements, including risk register, annual monitoring, escalation, corrective action, and strict non-retaliation.'],
                    ['num' => 2, 'code' => 'CTFH-FWA-002', 'page' => 13, 'title' => 'Fraud, Waste and Abuse (FWA) Prevention and Reporting', 'summary' => 'Prohibits false claims, billing unrendered services, or altering records; establishes internal FWA reporting, investigation, claims/overpayment controls, and required ND HHS notification when an employee is terminated for suspected fraudulent behavior.'],
                    ['num' => 3, 'code' => 'CTFH-CIR-003', 'page' => 18, 'title' => 'Critical Incident Reporting and Response', 'summary' => 'Defines immediate participant protection (never delay 911 for management approval), evidence preservation, objective factual reporting, mandatory external ND HHS/APS reporting, impartial investigation, remediation plans, and trend analysis.'],
                    ['num' => 4, 'code' => 'CTFH-ES-004',  'page' => 23, 'title' => 'Employee and Contractor Screening', 'summary' => 'Requires pre-service identity check, QSP Enrollment Portal screening, ND HHS approval, and SFN 749 verification before direct service (pending applications are never treated as approval), plus ongoing monitoring and immediate access revocation on separation.'],
                    ['num' => 5, 'code' => 'CTFH-SUP-005', 'page' => 27, 'title' => 'Employee Supervision', 'summary' => 'Defines supervisory structure, observation/review methods, minimum frequency (onboarding, first 30 days, monthly doc/EVV review, quarterly check-ins, and immediate incident follow-up), corrective supervision, and escalation.'],
                ],
            ],
            [
                'part'     => 'Part 2',
                'title'    => 'Staff Conduct, Participant Protection, Service Continuity and Complaints',
                'pages'    => 'pp. 31–64',
                'icon'     => 'fa-user-check',
                'policies' => [
                    ['num' => 6,  'code' => 'CTFH-CON-006',  'page' => 32, 'title' => 'Smoking, Alcohol and Illegal Drug Use (incl. E-Cigarettes & Vaping)', 'summary' => 'Strictly prohibits smoking, vaping, alcohol, or illegal drugs in participant homes or vehicles, reporting to duty impaired, or leaving a participant unattended to smoke/vape; requires immediate removal from duty if impairment is suspected.'],
                    ['num' => 7,  'code' => 'CTFH-GM-007',   'page' => 35, 'title' => 'Gifts and Money from Participants', 'summary' => 'Prohibits soliciting or accepting cash, gift cards, loans, tips, financial transfers, or becoming a beneficiary; sets strict receipt, approval, change-return, and anti-commingling rules for authorized participant purchases.'],
                    ['num' => 8,  'code' => 'CTFH-PBH-008',  'page' => 38, 'title' => 'Personal Business in a Participant\'s Home', 'summary' => 'Prohibits personal errands, bringing children/relatives/visitors, selling products, unauthorized use of participant phones/internet/vehicles, or claiming service time while absent or not performing authorized duties.'],
                    ['num' => 9,  'code' => 'CTFH-PPF-009',  'page' => 40, 'title' => 'Participant Property, Food and Money', 'summary' => 'Protects participant belongings, groceries, and financial resources; bars consuming food without express permission, removing items, photographing private documents, or keeping participant change; mandates immediate reporting of loss or theft.'],
                    ['num' => 10, 'code' => 'CTFH-TSD-010',  'page' => 43, 'title' => 'Timeliness of Service Delivery and Referral Response', 'summary' => 'Requires accepting referrals only when qualified capacity exists, immediate escalation of emergency referrals, documented referral tracking, and prompt supervisor/participant notification on late arrivals or missed visits.'],
                    ['num' => 11, 'code' => 'CTFH-7DC-011',  'page' => 46, 'title' => 'Seven-Day Service Coverage Plan', 'summary' => 'Establishes advance weekly scheduling checked against authorizations and overlaps, qualified backup staffing (never assigning unqualified staff to fill a gap), coverage failure escalation, and zero billing for undelivered visits.'],
                    ['num' => 12, 'code' => 'CTFH-ABS-012',  'page' => 49, 'title' => 'Staff Absence and Replacement Coverage', 'summary' => 'Requires immediate call-out notice to the supervisor (never arranging unapproved substitutes or recording shifts not worked), verified backup coverage, transparent handling of unfilled shifts, and absence pattern review.'],
                    ['num' => 13, 'code' => 'CTFH-CONF-013', 'page' => 52, 'title' => 'Confidentiality and Protection of Participant Information', 'summary' => 'Enforces HIPAA and ND Medicaid confidentiality with individual accounts, no password sharing, immediate access revocation on separation, audit trails, no social media/unauthorized messaging of PHI, and immediate breach reporting.'],
                    ['num' => 14, 'code' => 'CTFH-COM-014',  'page' => 56, 'title' => 'Participant Complaint and Grievance Procedure', 'summary' => 'Guarantees non-retaliatory complaint access (verbal, written, phone, or representative), 2-business-day acknowledgement standard, immediate safety assessment, objective investigation, 15-business-day written resolution target, and trend tracking.'],
                    ['num' => 15, 'code' => 'CTFH-AN-015',   'page' => 61, 'title' => 'Abuse, Neglect, Mistreatment and Exploitation Trend Analysis', 'summary' => 'Mandates at least quarterly trend reviews across incidents, complaints, med errors, missed visits, and audit findings to identify systemic patterns, implement preventive actions, and verify effectiveness with Agency Owner oversight.'],
                ],
            ],
            [
                'part'     => 'Part 3',
                'title'    => 'Fraud Prevention, Participant Protection, Staff Competency, Investigations and Care Coordination',
                'pages'    => 'pp. 65–97',
                'icon'     => 'fa-scale-balanced',
                'policies' => [
                    ['num' => 16, 'code' => 'CTFH-COMP-016',   'page' => 66, 'title' => 'Fraud, Waste and Abuse Prevention Training', 'summary' => 'Requires FWA detection and reporting training during orientation (before independent duty) and annually, covering Medicaid integrity, EVV, duplicate billing, conflicts of interest, whistleblower protection, and reporting channels.'],
                    ['num' => 17, 'code' => 'CTFH-SAF-017',    'page' => 70, 'title' => 'Prevention of Harm and Protection of Participants', 'summary' => 'Defines forms of harm, pre-assignment participant-specific risk assessments (mobility, falls, swallowing, meds, environment), immediate danger response, and strict prohibition of unauthorized restraints, abandonment, or retaliation.'],
                    ['num' => 18, 'code' => 'CTFH-INC-018',    'page' => 74, 'title' => 'Critical Incident Reporting and Employee Training', 'summary' => 'Mandates orientation, annual, and remedial training on recognizing reportable critical events, preserving factual records, immediate safety/supervisor escalation, and non-retaliation for good-faith reporting.'],
                    ['num' => 19, 'code' => 'CTFH-HR-019',     'page' => 77, 'title' => 'Employee Competency and Task Authorization', 'summary' => 'Confirms employment alone never authorizes every task; mandates pre-assignment verification, practical return demonstration (a signed attendance sheet alone does not prove competency), NPOC/SFN 576 for EPCS tasks, and a Competency Register.'],
                    ['num' => 20, 'code' => 'CTFH-PART-020',   'page' => 81, 'title' => 'Participant and Family Education', 'summary' => 'Ensures accessible communication (language, cognitive/sensory accommodations) of authorized services, rights, grievances, emergency procedures, privacy, and abuse reporting at service start and upon material changes.'],
                    ['num' => 21, 'code' => 'CTFH-RIGHTS-021', 'page' => 84, 'title' => 'Participant Rights and Dignity', 'summary' => 'Upholds participant rights to respect, non-discrimination, privacy, informed choice (including the right to decline services), freedom from abuse/retaliation, and active care-plan participation.'],
                    ['num' => 22, 'code' => 'CTFH-COMP-022',   'page' => 87, 'title' => 'Anonymous Feedback and Complaint Access', 'summary' => 'Provides multiple accessible channels—including anonymous feedback—that are logged, assessed for immediate safety risk, investigated fairly without rejection for anonymity, and protected against retaliation.'],
                    ['num' => 23, 'code' => 'CTFH-INV-023',    'page' => 89, 'title' => 'Internal Investigation Procedure', 'summary' => 'Establishes a 10-step impartial investigation framework (register, risk assessment, evidence preservation, plan, separate interviews, document review, findings classification, corrective action, written report) without delaying mandatory external reporting.'],
                    ['num' => 24, 'code' => 'CTFH-SAF-024',    'page' => 93, 'title' => 'Protection of Participants During Investigations', 'summary' => 'Prioritizes participant safety via employee reassignment/removal, increased supervision, alternative staffing, case-manager coordination, and zero retaliation while investigations proceed.'],
                    ['num' => 25, 'code' => 'CTFH-OPS-025',    'page' => 95, 'title' => 'Coordination with Case Managers and Other Service Providers', 'summary' => 'Establishes verification of authorizations before service, prompt communication of health/support changes, documented coordination logs, and written clarification of conflicting or unclear instructions.'],
                ],
            ],
            [
                'part'     => 'Part 4',
                'title'    => 'Participant Needs, Documentation, Billing, Medication Assistance and Staff Competency (HCBS)',
                'pages'    => 'pp. 98–124',
                'icon'     => 'fa-pills',
                'policies' => [
                    ['num' => 26, 'code' => 'Policy 26', 'page' => 99,  'title' => 'Changes in Participant Health and Support Needs', 'summary' => 'Requires prompt reporting of ADL/mobility decline, swallowing issues, wounds, falls, or behavioral changes within approved HCBS scope; calls 911 in emergencies without delaying for management approval and prohibits independently altering care/meds.'],
                    ['num' => 27, 'code' => 'Policy 27', 'page' => 102, 'title' => 'Service Documentation and Billing Integrity', 'summary' => 'Mandates billing only for actually delivered, authorized, contemporaneously documented services (never based solely on scheduled shifts or copied notes), with pre-submission overlap/unit checks and Compliance sample audits.'],
                    ['num' => 28, 'code' => 'Policy 28', 'page' => 105, 'title' => 'Time, Task and Attendance Recording', 'summary' => 'Requires recording actual start/end times and delivered tasks (never pre-charting), documenting missed/interrupted visits truthfully, traceable corrections preserving audit trail, and prohibiting buddy clock-ins or credential sharing.'],
                    ['num' => 29, 'code' => 'Policy 29', 'page' => 108, 'title' => 'Internal Employee Record Reviews', 'summary' => 'Mandates pre-service HR file verification and periodic internal audits (quarterly for higher-risk files, annually for all active staff) across applications, HHS screening, credentials, training, policies, driving records, and separation/access termination.'],
                    ['num' => 30, 'code' => 'Policy 30', 'page' => 110, 'title' => 'HCBS Medication Assistance and Participant Self-Administration', 'summary' => 'Clarifies CTFLH operates under HCBS / Waiver Personal Care: medication assistance is strictly limited to 4 routine oral self-administration steps ONLY — (1) open container, (2) help position participant, (3) assist with drinking fluid, (4) recap container. Prohibits selecting/setting up doses, placing meds in mouth, injections, feeding tubes, or administering meds without separate approved authority (e.g., EPCS).'],
                    ['num' => 31, 'code' => 'Policy 31', 'page' => 114, 'title' => 'Medication Storage, Security and Disposal', 'summary' => 'Clarifies HCBS employees do not assume custody/control of participant medications, must not organize doses or independently dispose of medications/controlled substances, and must report unsecured, tampered, or missing meds immediately.'],
                    ['num' => 32, 'code' => 'Policy 32', 'page' => 116, 'title' => 'Controlled Medication and Narcotic Counting', 'summary' => 'Clarifies current HCBS authority does not independently authorize administering controlled meds or running narcotic custody counts; requires reporting suspected missing meds/diversion immediately without altering containers or backdating count records.'],
                    ['num' => 33, 'code' => 'Policy 33', 'page' => 118, 'title' => 'Medication Errors, Omissions and Discrepancies', 'summary' => 'Requires immediate safety response (911 if urgent), seeking direction from a licensed professional rather than independently repeating/withholding/altering a dose, prompt internal/external reporting, Compliance investigation, and non-retaliation.'],
                    ['num' => 34, 'code' => 'Policy 34', 'page' => 121, 'title' => 'Medication-Related Training and Competency', 'summary' => 'Establishes that training alone never expands agency authorization or legal scope; mandates documented HCBS instruction covering the 4 permitted steps, recognizing inability to self-administer, reporting, and prohibited administration acts.'],
                    ['num' => 35, 'code' => 'Policy 35', 'page' => 123, 'title' => 'Nursing Oversight, Delegation and Professional Scope', 'summary' => 'Clarifies HCBS enrollment does not automatically authorize EPCS, Community Support Services, or nursing services; strictly prohibits informal verbal delegation by family, participants, or supervisors and requires case-manager escalation when needs exceed HCBS scope.'],
                ],
            ],
            [
                'part'     => 'Part 5',
                'title'    => 'Service Authorization, EVV, Billing Controls, Staffing, Corrective Action, QA & Comprehensive EVV Policy',
                'pages'    => 'pp. 125–188',
                'icon'     => 'fa-chart-line',
                'policies' => [
                    ['num' => 36, 'code' => 'Policy 36',        'page' => 126, 'title' => 'Verification of Service Authorization', 'summary' => 'Mandates verifying valid authorizations (category, units, dates, tasks) prior to service delivery; referrals, pending applications, or verbal assurances are never treated as approved authorizations.'],
                    ['num' => 37, 'code' => 'Policy 37',        'page' => 128, 'title' => 'Electronic Visit Verification (EVV) Compliance', 'summary' => 'Requires truthful individual-credential EVV clock-in/out capturing participant, employee, date, start/end times, and location, approved downtime/exception procedures, and periodic supervisory reconciliation.'],
                    ['num' => 38, 'code' => 'Policy 38',        'page' => 131, 'title' => 'Medicaid Claims Review and Approval', 'summary' => 'Establishes separation between service delivery, claim preparation, and pre-submission review checking eligibility, authorizations, EVV, and service notes, holding discrepant claims until resolved.'],
                    ['num' => 39, 'code' => 'Policy 39',        'page' => 133, 'title' => 'Duplicate and Overlapping Service Prevention', 'summary' => 'Prevents duplicate claims or prohibited overlapping/concurrent services via participant service profiles, scheduling conflict checks, pre-billing overlap reviews, and Compliance escalation.'],
                    ['num' => 40, 'code' => 'Policy 40',        'page' => 135, 'title' => 'Claim Corrections, Overpayments and Refunds', 'summary' => 'Mandates prompt, transparent investigation of billing errors and potential overpayments, prohibiting concealment or record alteration, with documented adjustments, voids, or Medicaid repayments.'],
                    ['num' => 41, 'code' => 'Policy 41',        'page' => 138, 'title' => 'Staff Scheduling and Service Coverage', 'summary' => 'Requires qualification verification before shift assignment, documented schedule changes, clear attribution when multiple staff serve a participant, and zero scheduling to inflate hours or create overlaps.'],
                    ['num' => 42, 'code' => 'Policy 42',        'page' => 140, 'title' => 'Employee Absence and Missed Service Response', 'summary' => 'Establishes prompt absence notice, safety assessment, qualified replacement assignment (staffing shortages never justify unqualified replacements), case-manager communication on uncovered visits, and zero billing for undelivered care.'],
                    ['num' => 43, 'code' => 'Policy 43',        'page' => 142, 'title' => 'Corrective Action and Performance Improvement', 'summary' => 'Establishes risk-assessed Corrective Action Plans (root cause, owner, deadline, verification, monitoring), proportionate progressive employee actions, and documented effectiveness reviews (a signed training sheet alone is not proof of correction).'],
                    ['num' => 44, 'code' => 'Policy 44',        'page' => 145, 'title' => 'Record Retention, Access and Secure Disposal (7-Year Rule)', 'summary' => 'Mandates 7-year service record retention from date of service per the January 2026 Agency QSP Handbook (including after closure or death), litigation/audit preservation holds, restricted access, and secure disposal once eligible.'],
                    ['num' => 45, 'code' => 'Policy 45',        'page' => 147, 'title' => 'Document Correction and Audit Trail Integrity', 'summary' => 'Prohibits erasing, obscuring, backdating, or fabricating records; requires single-line paper corrections or authorized electronic audit-trail amendments, clearly labeled late entries, and Compliance escalation for med/EVV/billing corrections.'],
                    ['num' => 46, 'code' => 'Policy 46',        'page' => 149, 'title' => 'Regulatory Communication and HHS Correspondence', 'summary' => 'Restricts official HHS responses to authorized management, enforces written-channel compliance (including during temporary sanctions), maintains a Regulatory Correspondence Register, and distinguishes confirmed facts from pending items.'],
                    ['num' => 47, 'code' => 'Policy 47',        'page' => 152, 'title' => 'Participant Transition and Continuity of Care', 'summary' => 'Requires coordinated, safe participant transitions with case managers and receiving providers when scope/authorizations change; strictly prohibits participant abandonment or withholding transition information.'],
                    ['num' => 48, 'code' => 'Policy 48',        'page' => 154, 'title' => 'Emergency Response and Service Continuity', 'summary' => 'Prioritizes participant life/safety (immediate 911 escalation), prompt supervisor notification, emergency/backup contact maintenance, and rapid continuity coordination during severe weather or service disruptions.'],
                    ['num' => 49, 'code' => 'Policy 49',        'page' => 156, 'title' => 'Privacy Incident and Unauthorized Disclosure Response', 'summary' => 'Mandates immediate reporting of lost records/devices, credential misuse, misdelivery, or unauthorized PHI viewing, followed by containment, Privacy/Compliance assessment, required notifications, and corrective controls.'],
                    ['num' => 50, 'code' => 'Policy 50',        'page' => 158, 'title' => 'Quality Assurance and Continuous Improvement', 'summary' => 'Establishes monthly high-risk billing/CAP reviews, quarterly employee/training/trend reviews, and annual compliance program audits under Administrator and Compliance Manager oversight.'],
                    ['num' => 51, 'code' => 'CTFH-COM-EVV-001', 'page' => 161, 'is_new' => true, 'title' => 'Electronic Visit Verification (EVV) Policy and Procedure (Full Standard + Appendices A–C)', 'summary' => 'NEW comprehensive 23-section EVV policy under 21st Century Cures Act §12006 & ND Medicaid open EVV model: covers Therap EVV & mandatory Therap Service Auth/CIR-GER rules, all 6 required EVV data elements, clock-in/out workflow, manual correction approval & EVV Exception Register, Monthly EVV/Billing Reconciliation, Overlapping Visit investigations, Daily/Weekly/Monthly/Quarterly Audit Schedule, Risk Ratings (Critical/High/Moderate/Low), 5-Stage Implementation Plan, plus Appendix A (EVV Daily Staff Checklist, p.183), Appendix B (EVV Exception & Manual Correction Form, p.184), and Appendix C (Monthly EVV & Billing Audit Checklist, p.186).'],
                ],
            ],
        ],
    ];
}

/**
 * Employee Policy Acknowledgement & Compliance Agreement (CTFH-HR-FORM-001)
 */
function portal_compliance_agreement_catalog(): array
{
    return [
        'ref_code' => 'CTFH-HR-FORM-001',
        'version'  => 'Version 1.0',
        'policy_areas' => [
            1  => 'Compliance Program and Regulatory Responsibilities',
            2  => 'Fraud, Waste and Abuse Prevention',
            3  => 'Critical Incident Reporting and Response',
            4  => 'Employee and Contractor Screening',
            5  => 'Employee Supervision and Performance',
            6  => 'Professional Conduct, Smoking, Alcohol and Drug Use',
            7  => 'Gifts, Money and Financial Transactions with Participants',
            8  => 'Participant Property and Personal Belongings',
            9  => 'Timeliness of Services and Service Coverage',
            10 => 'Confidentiality and Privacy Protection',
            11 => 'Participant Complaints and Grievances',
            12 => 'Prevention of Abuse, Neglect and Exploitation',
            13 => 'Participant Rights, Dignity and Protection',
            14 => 'Employee Competency and Authorized Duties',
            15 => 'Internal Investigation and Cooperation',
            16 => 'Changes in Participant Health and Support Needs',
            17 => 'Service Documentation and Billing Integrity',
            18 => 'Timekeeping, Attendance and EVV',
            19 => 'Participant Service Authorization',
            20 => 'Medication Assistance and Self-Administration',
            21 => 'Medication-Related Concerns and Reporting',
            22 => 'Nursing Oversight and Professional Scope',
            23 => 'Corrective Action and Performance Improvement',
            24 => 'Record Retention and Documentation Integrity',
            25 => 'Emergency Response and Continuity of Care',
            26 => 'Quality Assurance and Continuous Improvement',
        ],
        'declarations' => [
            1  => 'I have received access to the Care That Feels Like Home Policies and Procedures Manual and understand that it is my ongoing responsibility to read, understand, and comply with all applicable agency policies.',
            2  => 'I understand that I must comply with all North Dakota Medicaid, HHS, QSP, federal HIPAA, and agency regulatory requirements in every aspect of my duties.',
            3  => 'I will perform only tasks for which I am trained, competent, and specifically authorized by the agency and the participant\'s active service plan.',
            4  => 'I will maintain strict participant confidentiality, protect all verbal, written, and electronic PHI, and never share unauthorized information or credentials.',
            5  => 'I will uphold participant rights, dignity, safety, and autonomy at all times, and maintain professional boundaries (no gifts, loans, personal business, smoking, alcohol, or drugs on duty).',
            6  => 'I will immediately report any suspected abuse, neglect, mistreatment, exploitation, critical incident, safety hazard, or change in participant condition.',
            7  => 'I will accurately and honestly record all shift times, EVV clock-ins/outs, service notes, and MAR entries contemporaneously—never falsifying, backdating, or billing for unrendered services.',
            8  => 'I will follow agency attendance, timeliness, and call-off replacement procedures and never cancel services directly with a participant without supervisor approval.',
            9  => 'I will report any suspected Fraud, Waste, or Abuse (FWA), privacy breach, billing irregularity, or compliance concern in good faith without fear of retaliation.',
            10 => 'I will cooperate fully and truthfully with any internal quality review, regulatory inspection, or agency investigation.',
            11 => 'I understand that policies may be updated periodically and I agree to review and comply with all revisions communicated by management.',
            12 => 'I understand that failure to comply with Care That Feels Like Home policies may result in corrective action, retraining, suspension, termination of employment, and/or regulatory reporting.',
        ],
        'wpc_permitted' => [
            '1. Open or remove medication from its original pharmacy-labeled container or pre-filled dispenser.',
            '2. Help position the participant safely to self-administer their medication.',
            '3. Assist the participant with water or approved fluid needed to swallow the medication.',
            '4. Recap and safely return the medication container to its designated storage location.',
        ],
        'wpc_acknowledgements' => [
            'I understand the difference between WPC Assistance with Self-Administration (Task Code S) and Medication Administration (Task Code A).',
            'I will NOT pour, measure, crush, split, draw up, pre-fill pill organizers, or physically administer medications unless specifically credentialed and delegated in writing by an RN.',
            'I will verify the participant\'s service authorization and follow the Six Rights (Right Participant, Medication, Dose, Route, Time, Documentation) before every medication task.',
            'I will immediately check participant safety (calling 911 if urgent) and report any medication error, refusal, missed dose, discrepancy, or adverse reaction to my supervisor/RN.',
            'I will follow controlled medication security and two-person shift count requirements whenever applicable.',
            'I will chart accurately on the Daily MAR (CTFLH-MAR-01) immediately after each task and never alter signed records without a documented audit-trail correction.',
            'I will complete required NDCPD Medication Training and practical competency sign-off before performing medication assistance tasks.',
        ],
        'compliance_checks' => [
            'identity_confirmed'     => 'Employee identity confirmed',
            'policies_provided'      => 'Applicable policies provided',
            'acknowledgement_signed' => 'Employee acknowledgement signed',
            'med_policy_reviewed'    => 'Medication-assistance policy reviewed, if applicable',
            'additional_training'    => 'Required additional training identified',
            'outstanding_competency' => 'Outstanding competency requirements identified',
            'employee_file_updated'  => 'Employee file updated',
        ],
    ];
}

/**
 * Helper to create a standard checklist form definition
 */
function _portal_make_checklist_form(string $code, string $folder, string $title, array $items, string $category = 'client_file'): array
{
    return [
        'code'           => $code,
        'folder'         => $folder,
        'title'          => $title,
        'type'           => 'checklist',
        'client_visible' => false,
        'category'       => $category,
        'checklist_items'=> $items,
        'notes_label'    => 'Checklist Summary / Follow-up Notes',
    ];
}

/**
 * All 29 Client / Participant File Forms (CTFLH - Client File Forms.pdf)
 * Clients see ONLY the 5 forms where client_visible => true (01-B, 07-B, 08-B, 08-C, 10-B).
 * Staff & Admin can access all 29 forms.
 */
function portal_client_forms_catalog(): array
{
    return [
        // Folder 01: Identification & Admission
        '01-A' => _portal_make_checklist_form('01-A', '01 Identification & Admission', 'Identification & Admission File Checklist', [
            'Referral form / initial intake inquiry documented',
            'Admission & intake form (01-B) completed and signed',
            'Participant legal name, DOB, address & phone verified',
            'ND Medicaid ID & payer eligibility verified',
            'Emergency contact & responsible party information on file',
            'Primary care physician & pharmacy details recorded',
            'Power of Attorney / Guardianship documentation (if applicable)',
            'Hospital / evacuation & emergency preparedness info recorded',
            'Service start date & assigned caregiver documented',
            'Participant rights packet provided at admission',
            'Signed service consent (08-B) on file',
            'HIPAA Notice of Privacy Practices acknowledged',
        ]),
        '01-B' => [
            'code'           => '01-B',
            'folder'         => '01 Identification & Admission',
            'title'          => 'Admission and Intake Form',
            'type'           => 'fields',
            'client_visible' => true,
            'description'    => 'Participant demographic, emergency contact, physician, pharmacy, and initial service intake record.',
            'fields' => [
                ['key' => 'dob', 'label' => 'Date of Birth', 'type' => 'date'],
                ['key' => 'phone', 'label' => 'Participant Phone Number', 'type' => 'text'],
                ['key' => 'address', 'label' => 'Home Street Address, City, State, ZIP', 'type' => 'text'],
                ['key' => 'preferred_language', 'label' => 'Preferred Language & Communication Needs', 'type' => 'text'],
                ['key' => 'emergency_contact', 'label' => 'Primary Emergency Contact (Name, Relationship & Phone)', 'type' => 'text'],
                ['key' => 'secondary_contact', 'label' => 'Secondary Contact / Guardian / POA (Name & Phone)', 'type' => 'text'],
                ['key' => 'primary_physician', 'label' => 'Primary Care Physician (Name, Clinic & Phone)', 'type' => 'text'],
                ['key' => 'pharmacy_info', 'label' => 'Preferred Pharmacy (Name & Phone)', 'type' => 'text'],
                ['key' => 'allergies_diagnoses', 'label' => 'Known Allergies, Medical Conditions & Mobility Needs', 'type' => 'textarea'],
                ['key' => 'case_manager', 'label' => 'ND Case Manager / Referral Source (Name & Contact)', 'type' => 'text'],
                ['key' => 'requested_services', 'label' => 'Requested Home Care Services & Preferred Schedule', 'type' => 'textarea'],
            ],
        ],

        // Folder 02: Assessment & Authorization
        '02-A' => _portal_make_checklist_form('02-A', '02 Assessment & Authorization', 'Assessment & Authorization File Checklist', [
            'Initial home safety & functional assessment completed',
            'ND Medicaid / QSP service authorization received',
            'Authorized service codes & billing units verified',
            'Authorization start and expiration dates logged',
            'Service Authorization Verification Form (02-B) signed',
            'Care level (WPC vs. EPCS / Personal Care / Homemaker / Respite) confirmed',
            'Physician orders obtained (where clinically required)',
            'Reassessment / renewal reminder date calendared',
            'Authorization changes or addenda filed chronologically',
            'Case manager contact confirmed for unit updates',
            'Overlapping / third-party service conflict check completed',
            'Supervisory authorization audit sign-off completed',
        ]),
        '02-B' => [
            'code'           => '02-B',
            'folder'         => '02 Assessment & Authorization',
            'title'          => 'Service Authorization Verification',
            'type'           => 'fields',
            'client_visible' => false,
            'description'    => 'Verification of active ND Medicaid / QSP service authorizations, unit limits, and effective period.',
            'fields' => [
                ['key' => 'payer_program', 'label' => 'Payer / Waiver Program (e.g., ND Medicaid SPED, Ex-SPED, HCBS, Private)', 'type' => 'text'],
                ['key' => 'auth_number', 'label' => 'Authorization / Plan Reference Number', 'type' => 'text'],
                ['key' => 'auth_start', 'label' => 'Authorization Effective Start Date', 'type' => 'date'],
                ['key' => 'auth_end', 'label' => 'Authorization Expiration Date', 'type' => 'date'],
                ['key' => 'authorized_codes', 'label' => 'Authorized Service Codes & Approved Units/Hours', 'type' => 'textarea'],
                ['key' => 'case_manager_verified', 'label' => 'Case Manager Verified With (Name & Date)', 'type' => 'text'],
                ['key' => 'med_auth_scope', 'label' => 'Medication Task Authorized? (None / WPC Assistance / EPCS Administration)', 'type' => 'select', 'options' => ['None', 'WPC — Assistance with Self-Administration', 'EPCS / RN-Delegated Medication Administration']],
                ['key' => 'verification_notes', 'label' => 'Special Conditions, Exclusions & Verification Notes', 'type' => 'textarea'],
            ],
        ],

        // Folder 03: Individual Care & Support
        '03-A' => _portal_make_checklist_form('03-A', '03 Individual Care & Support', 'Individual Care & Support Plan Checklist', [
            'Individual Care & Support Plan (03-B) completed',
            'Participant and/or representative participated in plan creation',
            'ADL / IADL support tasks clearly specified',
            'Fall prevention & mobility transfer plan documented',
            'Dietary preferences, allergies & meal prep needs recorded',
            'Communication, cultural & behavioral supports documented',
            'Emergency / backup care plan documented',
            'Medication support level clearly stated in care plan',
            'Caregiver orientation to client-specific plan documented',
            'Quarterly or condition-change plan review completed',
            'Copy of care plan provided to participant/representative',
            'Supervisor / RN approval signature obtained',
        ]),
        '03-B' => [
            'code'           => '03-B',
            'folder'         => '03 Individual Care & Support',
            'title'          => 'Individual Care and Support Plan',
            'type'           => 'fields',
            'client_visible' => false,
            'description'    => 'Person-centered care goals, scheduled tasks, safety precautions, and daily support instructions.',
            'fields' => [
                ['key' => 'plan_type', 'label' => 'Plan Type', 'type' => 'select', 'options' => ['Initial Care Plan', 'Periodic Review', 'Change-of-Condition Update']],
                ['key' => 'participant_goals', 'label' => 'Participant Personal Goals & Preferences', 'type' => 'textarea'],
                ['key' => 'adl_tasks', 'label' => 'Personal Care / ADL Tasks (Bathing, Dressing, Grooming, Mobility, Toileting)', 'type' => 'textarea'],
                ['key' => 'iadl_tasks', 'label' => 'Homemaker / IADL Tasks (Meals, Laundry, Housekeeping, Errands, Transport)', 'type' => 'textarea'],
                ['key' => 'safety_precautions', 'label' => 'Safety Risks, Fall Precautions, Assistive Devices & Emergency Steps', 'type' => 'textarea'],
                ['key' => 'med_support_plan', 'label' => 'Medication Support Level & Special Instructions', 'type' => 'textarea'],
                ['key' => 'visit_schedule', 'label' => 'Authorized Days, Shift Times & Backup Plan', 'type' => 'textarea'],
                ['key' => 'participant_rep_sig', 'label' => 'Participant / Representative Acknowledgment Signature', 'type' => 'text'],
            ],
        ],

        // Folder 04: Medical & Medication
        '04-A' => _portal_make_checklist_form('04-A', '04 Medical & Medication', 'Medical & Medication File Checklist', [
            'Current allergies & adverse drug reactions documented',
            'Current Medication Reconciliation (04-B) completed',
            'Prescriber orders match pharmacy container labels',
            'Medication Task Authorization & Competency (04-C) on file',
            'Daily MAR (CTFLH-MAR-01 / 04-E) active and audited',
            'PRN medication parameters & follow-up instructions documented',
            'Controlled medication log (04-F) active (if applicable)',
            'Two-person shift count reconciliation (04-G) completed (if applicable)',
            'Medication storage safety verified in home',
            'Expired / discontinued medication disposal documented',
            'Medication error/refusal/omission forms (04-D) logged & reviewed',
            'RN delegation / oversight notes filed (if EPCS)',
            'Hospital discharge medication updates reconciled',
            'Monthly RN / supervisor MAR audit completed',
        ]),
        '04-B' => [
            'code'           => '04-B',
            'folder'         => '04 Medical & Medication',
            'title'          => 'Medication Reconciliation Form',
            'type'           => 'table',
            'client_visible' => false,
            'description'    => 'Complete list of current prescriptions, OTCs, supplements, dosages, prescribers, and reconciliation status.',
            'fields' => [
                ['key' => 'allergies', 'label' => 'Known Drug / Food Allergies & Reactions', 'type' => 'text'],
                ['key' => 'reconciliation_reason', 'label' => 'Reconciliation Trigger', 'type' => 'select', 'options' => ['Admission / Intake', 'Hospital / ER Discharge', 'New Prescription Order', 'Periodic Review']],
                ['key' => 'pharmacy_name', 'label' => 'Pharmacy Name & Phone', 'type' => 'text'],
            ],
            'table_columns' => ['Medication & Strength', 'Dose & Route', 'Frequency / Timing', 'Prescriber', 'Controlled? (Y/N)', 'Status / Discrepancy Notes'],
        ],
        '04-C' => [
            'code'           => '04-C',
            'folder'         => '04 Medical & Medication',
            'title'          => 'Medication Task Authorization & Competency',
            'type'           => 'fields',
            'client_visible' => false,
            'description'    => 'Client-specific authorization defining WPC assistance vs. RN-delegated administration and staff competency sign-off.',
            'fields' => [
                ['key' => 'staff_name', 'label' => 'Authorized Staff Member Full Name', 'type' => 'text'],
                ['key' => 'staff_credential', 'label' => 'Staff Role / Credential (QSP, CNA, Med Aide, LPN, RN)', 'type' => 'text'],
                ['key' => 'task_scope', 'label' => 'Authorized Scope', 'type' => 'select', 'options' => ['WPC — Assistance with Self-Administration Only (Code S)', 'EPCS / RN-Delegated Medication Administration (Code A)']],
                ['key' => 'permitted_routes', 'label' => 'Permitted Routes / Specific Tasks Authorized', 'type' => 'textarea'],
                ['key' => 'restrictions', 'label' => 'Explicit Restrictions / Tasks NOT Authorized', 'type' => 'textarea'],
                ['key' => 'demonstration_date', 'label' => 'Return Demonstration & Verification Date', 'type' => 'date'],
                ['key' => 'delegating_rn', 'label' => 'Delegating RN / Supervisor Name & License/Title', 'type' => 'text'],
            ],
        ],
        '04-D' => [
            'code'           => '04-D',
            'folder'         => '04 Medical & Medication',
            'title'          => 'Medication Error, Refusal or Omission Report',
            'type'           => 'fields',
            'client_visible' => false,
            'description'    => 'Immediate report for any wrong dose/time/med, participant refusal, unavailable med, or count discrepancy.',
            'fields' => [
                ['key' => 'event_datetime', 'label' => 'Date & Time of Event', 'type' => 'text'],
                ['key' => 'event_type', 'label' => 'Event Category', 'type' => 'select', 'options' => ['Participant Refusal (R)', 'Missed / Omitted Dose (M)', 'Medication Unavailable (U)', 'Wrong Time / Late Dose', 'Wrong Dose / Wrong Medication', 'Controlled Count Discrepancy', 'Adverse Reaction / Side Effect']],
                ['key' => 'medication_details', 'label' => 'Medication Name, Strength & Ordered Dose', 'type' => 'text'],
                ['key' => 'participant_condition', 'label' => 'Immediate Participant Safety Check & Condition', 'type' => 'textarea'],
                ['key' => 'notifications_made', 'label' => 'Who Was Notified & Time (Supervisor, RN, Prescriber, Pharmacy, 911, Family)', 'type' => 'textarea'],
                ['key' => 'instructions_received', 'label' => 'Clinical Instructions Received & Actions Taken', 'type' => 'textarea'],
                ['key' => 'root_cause_prevention', 'label' => 'Root Cause & Preventive Follow-Up Plan', 'type' => 'textarea'],
            ],
        ],
        '04-E' => [
            'code'           => '04-E',
            'folder'         => '04 Medical & Medication',
            'title'          => 'Medication Administration / Assistance Record (MAR)',
            'type'           => 'table',
            'client_visible' => false,
            'description'    => 'Supplemental participant file MAR log (for full daily interactive MAR charting, also use the Daily MAR Charting module).',
            'fields' => [
                ['key' => 'allergies', 'label' => 'Allergies', 'type' => 'text'],
                ['key' => 'authorized_task', 'label' => 'Authorized Task Scope', 'type' => 'select', 'options' => ['S — Assistance with Self-Administration (WPC)', 'A — Administration by Authorized Personnel Only']],
            ],
            'table_columns' => ['Date', 'Medication & Strength', 'Dose / Route', 'Scheduled / Actual Time', 'Task (S/A) & Outcome (C/R/M/H/U/N)', 'Staff Initials & Notes'],
        ],
        '04-F' => [
            'code'           => '04-F',
            'folder'         => '04 Medical & Medication',
            'title'          => 'Controlled Medication Transaction Record',
            'type'           => 'table',
            'client_visible' => false,
            'description'    => 'Running balance log for Schedule II–V controlled medications documenting every dose, delivery, or disposal.',
            'fields' => [
                ['key' => 'controlled_med', 'label' => 'Controlled Medication Name, Strength & Rx #', 'type' => 'text'],
                ['key' => 'pharmacy_prescriber', 'label' => 'Pharmacy & Prescriber Name', 'type' => 'text'],
            ],
            'table_columns' => ['Date & Time', 'Starting Count', 'Qty Used / Added', 'Ending Count', 'Staff Initials', 'Witness Initials / Notes'],
        ],
        '04-G' => [
            'code'           => '04-G',
            'folder'         => '04 Medical & Medication',
            'title'          => 'Two-Person Shift Controlled Med Reconciliation',
            'type'           => 'table',
            'client_visible' => false,
            'description'    => 'Shift-to-shift two-person physical count verification for controlled medications.',
            'fields' => [
                ['key' => 'discrepancy_found', 'label' => 'Any Count Discrepancy Identified?', 'type' => 'select', 'options' => ['No — Counts Match', 'Yes — Escalated Immediately to Supervisor/RN']],
                ['key' => 'discrepancy_notes', 'label' => 'Discrepancy Details & Escalation Reference (if Yes)', 'type' => 'textarea'],
            ],
            'table_columns' => ['Date & Shift Change Time', 'Medication Name', 'Log Balance', 'Physical Count', 'Outgoing Staff Signature', 'Incoming Staff Signature'],
        ],

        // Folder 05: Daily Service Delivery
        '05-A' => _portal_make_checklist_form('05-A', '05 Daily Service Delivery', 'Daily Service Delivery File Checklist', [
            'Daily service delivery notes (05-B) completed for every visit',
            'Tasks documented align with approved care plan (03-B)',
            'Start time, end time & total units recorded accurately',
            'Participant condition & observations noted each shift',
            'Refused tasks or participant absences clearly documented',
            'Changes in health/behavior escalated to supervisor',
            'No pre-charting, blank gaps, or unauthorized abbreviations',
            'Caregiver signature/initials present on every shift note',
            'Weekly supervisory review of service notes completed',
        ]),
        '05-B' => [
            'code'           => '05-B',
            'folder'         => '05 Daily Service Delivery',
            'title'          => 'Daily Service Delivery Note',
            'type'           => 'fields',
            'client_visible' => false,
            'description'    => 'Contemporaneous shift documentation of care tasks completed, participant condition, and visit times.',
            'fields' => [
                ['key' => 'visit_date', 'label' => 'Date of Service', 'type' => 'date'],
                ['key' => 'time_in', 'label' => 'Time In (Actual)', 'type' => 'text'],
                ['key' => 'time_out', 'label' => 'Time Out (Actual)', 'type' => 'text'],
                ['key' => 'service_type', 'label' => 'Authorized Service Type', 'type' => 'text'],
                ['key' => 'tasks_completed', 'label' => 'Care Plan Tasks Completed During Visit', 'type' => 'textarea'],
                ['key' => 'tasks_declined', 'label' => 'Tasks Declined / Not Applicable & Reason', 'type' => 'textarea'],
                ['key' => 'participant_observations', 'label' => 'Participant Condition, Mood, Nutrition, Mobility & Safety Observations', 'type' => 'textarea'],
                ['key' => 'followup_reported', 'label' => 'Concerns / Changes Reported to Supervisor (if any)', 'type' => 'textarea'],
            ],
        ],

        // Folder 06: EVV & Billing
        '06-A' => _portal_make_checklist_form('06-A', '06 EVV & Billing', 'EVV & Billing File Checklist', [
            'EVV clock-in and clock-out captured for all visits',
            'EVV GPS / telephony verification confirmed at participant location',
            'Manual EVV edits supported by documented exception reason',
            'Service delivery notes match EVV timestamps',
            'Authorized service units not exceeded',
            'No overlapping or duplicate caregiver visits detected',
            'Hospitalization / inpatient dates verified (no billing during admission)',
            'EVV & Billing Reconciliation (06-B) completed prior to claim submission',
            'Pre-billing compliance approval obtained',
            'Denied / adjusted claims tracked to resolution',
            'Overpayments refunded/adjusted within 60 days (if applicable)',
            '7-year billing backup archive complete',
        ]),
        '06-B' => [
            'code'           => '06-B',
            'folder'         => '06 EVV & Billing',
            'title'          => 'EVV and Billing Reconciliation',
            'type'           => 'table',
            'client_visible' => false,
            'description'    => 'Pre-billing reconciliation comparing authorized units, EVV timestamps, and daily service notes.',
            'fields' => [
                ['key' => 'billing_period', 'label' => 'Billing Period (Start – End Date)', 'type' => 'text'],
                ['key' => 'auth_units_remaining', 'label' => 'Authorized Units Available / Remaining', 'type' => 'text'],
                ['key' => 'reconciliation_result', 'label' => 'Pre-Billing Status', 'type' => 'select', 'options' => ['Approved for Claim Submission', 'Hold — EVV/Note Exception Pending', 'Adjustment / Refund Required']],
            ],
            'table_columns' => ['Service Date', 'Caregiver Name', 'EVV In / Out', 'Note Units', 'EVV Match? (Y/N)', 'Exception / Billing Action'],
        ],

        // Folder 07: Incidents & Complaints
        '07-A' => _portal_make_checklist_form('07-A', '07 Incidents & Complaints', 'Incidents & Complaints File Checklist', [
            'Incident or complaint report (07-B) filed promptly',
            'Participant immediate safety stabilized & 911/medical contacted if needed',
            'Supervisor & Compliance Director notified within required timeframe',
            'ND HHS / Adult Protective Services notified (if critical/mandatory)',
            'Case manager & family/guardian notified appropriately',
            'Witness statements (07-D) collected and signed',
            'Internal investigation & corrective action (07-C) completed',
            'Protective staffing action taken during investigation (if applicable)',
            'Logged in Central Agency Complaint Register (AG-01)',
            'Resolution communicated to participant/complainant',
            'Trend analysis & closure sign-off completed',
        ]),
        '07-B' => [
            'code'           => '07-B',
            'folder'         => '07 Incidents & Complaints',
            'title'          => 'Incident or Complaint Report',
            'type'           => 'fields',
            'client_visible' => true,
            'description'    => 'Report any safety incident, fall, missed visit, service concern, grievance, or suspected mistreatment.',
            'fields' => [
                ['key' => 'report_type', 'label' => 'Report Type', 'type' => 'select', 'options' => ['Service Complaint / Grievance', 'Fall / Physical Injury', 'Medication Incident', 'Missed / Late Visit', 'Property Concern', 'Suspected Abuse / Neglect / Exploitation', 'Medical Emergency / 911', 'Other Incident']],
                ['key' => 'incident_date_time', 'label' => 'Date & Time Incident Occurred', 'type' => 'text'],
                ['key' => 'incident_location', 'label' => 'Location Where Event Occurred', 'type' => 'text'],
                ['key' => 'persons_involved', 'label' => 'Persons / Staff Involved & Witnesses', 'type' => 'text'],
                ['key' => 'immediate_action', 'label' => 'Immediate Actions Taken for Safety', 'type' => 'textarea'],
                ['key' => 'notifications', 'label' => 'Who Was Notified (Supervisor, Family, Physician, 911, Case Manager)', 'type' => 'text'],
                ['key' => 'factual_description', 'label' => 'Factual Description of Incident or Complaint', 'type' => 'textarea'],
                ['key' => 'requested_resolution', 'label' => 'Requested Follow-Up / Preferred Resolution', 'type' => 'textarea'],
            ],
        ],
        '07-C' => [
            'code'           => '07-C',
            'folder'         => '07 Incidents & Complaints',
            'title'          => 'Investigation and Corrective Action Record',
            'type'           => 'fields',
            'client_visible' => false,
            'description'    => 'Internal investigation findings, root cause analysis, protective steps, and corrective action closure.',
            'fields' => [
                ['key' => 'incident_ref', 'label' => 'Related Incident / Complaint Reference ID', 'type' => 'text'],
                ['key' => 'investigator', 'label' => 'Lead Investigator Name & Title', 'type' => 'text'],
                ['key' => 'protective_measures', 'label' => 'Immediate Protective Measures Implemented', 'type' => 'textarea'],
                ['key' => 'evidence_reviewed', 'label' => 'Records, EVV, MAR & Witness Statements Reviewed', 'type' => 'textarea'],
                ['key' => 'findings_determination', 'label' => 'Investigation Findings & Substantiation Determination', 'type' => 'select', 'options' => ['Substantiated', 'Unsubstantiated', 'Inconclusive — Preventive Retraining Issued', 'Ongoing / Referred to External Authority']],
                ['key' => 'corrective_actions', 'label' => 'Corrective Action Plan, Responsible Person & Target Dates', 'type' => 'textarea'],
                ['key' => 'external_reporting', 'label' => 'External Regulatory / APS / HHS Notifications Completed', 'type' => 'text'],
                ['key' => 'closure_verification', 'label' => 'Closure Verification & Follow-Up Outcome', 'type' => 'textarea'],
            ],
        ],
        '07-D' => [
            'code'           => '07-D',
            'folder'         => '07 Incidents & Complaints',
            'title'          => 'Witness Statement Form',
            'type'           => 'fields',
            'client_visible' => false,
            'description'    => 'Factual first-hand witness account recorded for incident or complaint investigation.',
            'fields' => [
                ['key' => 'incident_ref', 'label' => 'Related Incident Reference ID & Date', 'type' => 'text'],
                ['key' => 'witness_name', 'label' => 'Witness Full Name & Role (Staff / Family / Participant / Other)', 'type' => 'text'],
                ['key' => 'witness_contact', 'label' => 'Witness Phone / Email', 'type' => 'text'],
                ['key' => 'statement_body', 'label' => 'Factual Statement (What You Directly Saw, Heard, or Did)', 'type' => 'textarea'],
                ['key' => 'witness_sig', 'label' => 'Witness Electronic Signature & Date', 'type' => 'text'],
            ],
        ],

        // Folder 08: Rights & Consent
        '08-A' => _portal_make_checklist_form('08-A', '08 Rights & Consent', 'Rights & Consent File Checklist', [
            'Participant Bill of Rights reviewed & copy provided',
            'Rights & Service Consent (08-B) signed by participant/representative',
            'Consent to Share Information / ROI (08-C) signed (if applicable)',
            'HIPAA Notice of Privacy Practices acknowledged',
            'Grievance & anonymous complaint instructions explained',
            'Emergency contact / advance directive preferences documented',
            'EVV & home visit expectations explained',
            'Consent expiration dates tracked',
            'Revocations or consent modifications filed promptly',
            'Annual re-verification of rights & consent completed',
        ]),
        '08-B' => [
            'code'           => '08-B',
            'folder'         => '08 Rights & Consent',
            'title'          => 'Participant Rights and Service Consent',
            'type'           => 'fields',
            'client_visible' => true,
            'description'    => 'Acknowledgment of Participant Bill of Rights, HIPAA Privacy Notice, grievance process, and consent to receive care.',
            'fields' => [
                ['key' => 'rights_received', 'label' => 'I have received and had explained to me the Care That Feels Like Home Participant Bill of Rights.', 'type' => 'select', 'options' => ['Yes — Received & Understood', 'Need Additional Explanation']],
                ['key' => 'privacy_received', 'label' => 'I acknowledge receipt of the HIPAA Notice of Privacy Practices and Confidentiality Policy.', 'type' => 'select', 'options' => ['Yes — Acknowledged', 'Request Printed Copy']],
                ['key' => 'grievance_explained', 'label' => 'I understand how to submit a complaint or grievance without fear of retaliation.', 'type' => 'select', 'options' => ['Yes — Understood', 'Need Contact Details']],
                ['key' => 'service_consent', 'label' => 'I consent to receive authorized home care services from Care That Feels Like Home.', 'type' => 'select', 'options' => ['Yes — I Consent to Services', 'Decline / Conditional']],
                ['key' => 'evv_consent', 'label' => 'I understand that caregivers use Electronic Visit Verification (EVV) to record shift arrival/departure.', 'type' => 'select', 'options' => ['Yes — Understood']],
                ['key' => 'emergency_consent', 'label' => 'In a medical emergency, staff are authorized to call 911 and notify my emergency contact.', 'type' => 'select', 'options' => ['Yes — Authorized', 'Special Advance Directive Applies']],
                ['key' => 'questions_preferences', 'label' => 'Questions, Cultural / Care Preferences, or Special Instructions', 'type' => 'textarea'],
                ['key' => 'rep_relationship', 'label' => 'Signer Role (Self / Legal Guardian / Power of Attorney / Authorized Representative)', 'type' => 'text'],
                ['key' => 'participant_signature', 'label' => 'Participant or Authorized Representative Full Signature', 'type' => 'text'],
            ],
        ],
        '08-C' => [
            'code'           => '08-C',
            'folder'         => '08 Rights & Consent',
            'title'          => 'Consent to Share Information (Release of Information)',
            'type'           => 'fields',
            'client_visible' => true,
            'description'    => 'HIPAA-compliant authorization allowing Care That Feels Like Home to share care information with named recipients.',
            'fields' => [
                ['key' => 'authorized_recipients', 'label' => 'Person(s) / Organization(s) Authorized to Receive Information (Name, Relationship & Phone/Address)', 'type' => 'textarea'],
                ['key' => 'info_to_share', 'label' => 'Specific Information Authorized to Be Shared (e.g., Care Plan, Schedule, Medication Updates, Health Changes)', 'type' => 'textarea'],
                ['key' => 'purpose_of_disclosure', 'label' => 'Purpose of Information Sharing (e.g., Care Coordination, Family Updates, Medical/Case Management)', 'type' => 'text'],
                ['key' => 'effective_until', 'label' => 'Authorization Expiration Date (or "One Year From Signature" / "Until Revoked")', 'type' => 'text'],
                ['key' => 'limitations_exclusions', 'label' => 'Limitations, Exclusions, or Revocation Instructions', 'type' => 'textarea'],
                ['key' => 'participant_signature', 'label' => 'Participant or Legal Representative Electronic Signature', 'type' => 'text'],
            ],
        ],

        // Folder 09: Communication
        '09-A' => _portal_make_checklist_form('09-A', '09 Communication', 'Communication & Coordination File Checklist', [
            'Communication & Coordination Log (09-B) maintained chronologically',
            'Case manager updates documented with date & outcome',
            'Physician / pharmacy / RN communications logged',
            'Participant & family phone/email updates recorded',
            'Schedule changes & backup staffing notices documented',
            'Hospitalization / ER discharge notifications logged',
            'Change-of-condition escalations linked to care plan updates',
            'Confidential communication preferences verified',
            'Supervisory review of open coordination items completed',
        ]),
        '09-B' => [
            'code'           => '09-B',
            'folder'         => '09 Communication',
            'title'          => 'Communication and Coordination Log',
            'type'           => 'table',
            'client_visible' => false,
            'description'    => 'Chronological log of care coordination contacts with case managers, providers, nurses, and family.',
            'fields' => [
                ['key' => 'log_summary', 'label' => 'Coordination Period / Summary Notes', 'type' => 'textarea'],
            ],
            'table_columns' => ['Date & Time', 'Contact Person & Role', 'Method (Phone/Email/Visit)', 'Topic / Information Shared', 'Follow-Up Action & Due Date', 'Staff Initials'],
        ],

        // Folder 10: Review & Monitoring
        '10-A' => _portal_make_checklist_form('10-A', '10 Review & Monitoring', 'Review & Monitoring File Checklist', [
            'Initial 30-day satisfaction & quality check completed',
            'Quarterly Participant Review & Monitoring (10-B) completed',
            'Home safety & care plan alignment verified during visit',
            'Caregiver punctuality, conduct & dignity verified with participant',
            'MAR & service documentation audit cross-checked',
            'Participant feedback & improvement suggestions documented',
            'Corrective actions from prior reviews verified closed',
            'Annual file retention & completeness audit completed',
            'Administrator / QA sign-off documented',
        ]),
        '10-B' => [
            'code'           => '10-B',
            'folder'         => '10 Review & Monitoring',
            'title'          => 'Participant Review, Monitoring & Satisfaction Feedback',
            'type'           => 'fields',
            'client_visible' => true,
            'description'    => 'Share feedback on caregiver quality, punctuality, respect, safety, and whether your care plan meets your needs.',
            'fields' => [
                ['key' => 'review_type', 'label' => 'Review Type', 'type' => 'select', 'options' => ['30-Day Check-In', 'Quarterly Review', 'Annual Review', 'Participant / Family Feedback']],
                ['key' => 'punctuality_rating', 'label' => 'Caregiver Punctuality & Reliability', 'type' => 'select', 'options' => ['Excellent', 'Satisfactory', 'Needs Improvement', 'Concern Reported']],
                ['key' => 'respect_dignity', 'label' => 'Respect, Dignity, Privacy & Compassion', 'type' => 'select', 'options' => ['Excellent', 'Satisfactory', 'Needs Improvement', 'Concern Reported']],
                ['key' => 'care_plan_met', 'label' => 'Are All Authorized Care Plan Tasks Being Completed Properly?', 'type' => 'select', 'options' => ['Yes — Consistently', 'Mostly — Minor Adjustments Needed', 'No — Immediate Review Needed']],
                ['key' => 'home_safety', 'label' => 'Do You Feel Safe & Comfortable With Your Assigned Caregiver(s)?', 'type' => 'select', 'options' => ['Yes — Completely', 'Somewhat — Would Like to Discuss', 'No — Request Supervisor Call']],
                ['key' => 'health_changes', 'label' => 'Any Recent Changes in Health, Medications, or Support Needs?', 'type' => 'textarea'],
                ['key' => 'participant_feedback', 'label' => 'Participant / Family Comments, Compliments, or Suggestions', 'type' => 'textarea'],
                ['key' => 'action_recommendations', 'label' => 'Follow-Up Recommendations / Care Plan Adjustments', 'type' => 'textarea'],
            ],
        ],

        // Agency Register
        'AG-01' => [
            'code'           => 'AG-01',
            'folder'         => 'Agency Register',
            'title'          => 'Central Agency Complaint & Grievance Register',
            'type'           => 'table',
            'client_visible' => false,
            'description'    => 'Centralized agency log tracking all participant and stakeholder complaints from intake through closure.',
            'fields' => [
                ['key' => 'register_period', 'label' => 'Register Period / Quarter', 'type' => 'text'],
                ['key' => 'trend_summary', 'label' => 'Quarterly Trend Analysis & QA Summary', 'type' => 'textarea'],
            ],
            'table_columns' => ['Complaint ID & Date', 'Participant / Complainant', 'Category / Policy Ref', 'Assigned Investigator', 'Resolution Summary & Date Closed', 'Status'],
        ],
    ];
}

/**
 * All 35 Staff Individual Personnel File Forms (CTFLH - Staff Individual Forms.pdf)
 */
function portal_staff_forms_catalog(): array
{
    return [
        // 00 Master Checklist
        '00.01' => [
            'code' => '00.01', 'folder' => '00 Master Personnel Checklist', 'title' => 'Master Personnel File Checklist', 'type' => 'table',
            'description' => 'Master audit register tracking completeness across all 12 employee personnel file sections.',
            'fields' => [['key' => 'audit_notes', 'label' => 'Overall File Audit Summary & Next Audit Date', 'type' => 'textarea']],
            'table_columns' => ['Section # & Category', 'Required Documents', 'Status (Complete/Missing/Expiring)', 'Expiration / Due Date', 'Verified By', 'Corrective Action'],
            'default_rows' => [
                ['01 Recruitment & Hire', 'Application, ID/Emergency, Refs, Offer, Agreement, Job Desc', '', '', '', ''],
                ['02 Background & Screening', 'Criminal Check, OIG/SAM Exclusion, Renewal Log', '', '', '', ''],
                ['03 Credentials & SFN 749', 'SFN 749 / CNA / LPN / RN License & Endorsements', '', '', '', ''],
                ['04 Training Records', 'Orientation, FWA Cert, Abuse/Neglect, Annual Training', '', '', '', ''],
                ['05 Medication Competency', 'NDCPD Med Training, Practicum, RN Competency', '', '', '', ''],
                ['06 Policy & Compliance', 'CTFH-HR-FORM-001, HIPAA, Code of Conduct', '', '', '', ''],
                ['07 Supervision & Performance', 'Probationary / Annual Evals, Meetings, PIPs', '', '', '', ''],
                ['08 Scheduling, Time & EVV', 'Timesheets, Assignments, Leave, EVV Exceptions', '', '', '', ''],
                ['09 Driver & Vehicle', 'Driver License, Auto Insurance, Safety Inspection', '', '', '', ''],
                ['10 Incidents & Investigations', 'Employee Incidents, Statements, Findings, CAPs', '', '', '', ''],
                ['11 Separation & Offboarding', 'Exit Interview, Access & Badge Revocation', '', '', '', ''],
            ],
        ],

        // 01 Recruitment & Hiring
        '01.01' => [
            'code' => '01.01', 'folder' => '01 Recruitment & Hiring', 'title' => 'Employment Application Record', 'type' => 'fields',
            'description' => 'Formal employee work history, education, credentials, and applicant attestation.',
            'fields' => [
                ['key' => 'position_applied', 'label' => 'Position Applied For', 'type' => 'text'],
                ['key' => 'contact_address', 'label' => 'Current Mailing Address, Phone & Email', 'type' => 'text'],
                ['key' => 'work_eligibility', 'label' => 'Authorized to Work in the United States?', 'type' => 'select', 'options' => ['Yes', 'No']],
                ['key' => 'education_training', 'label' => 'Education, Certifications & Healthcare Training', 'type' => 'textarea'],
                ['key' => 'employment_history', 'label' => 'Relevant Employment History (Employers, Dates, Duties)', 'type' => 'textarea'],
                ['key' => 'availability_shifts', 'label' => 'Shift Availability & Preferred Weekly Hours', 'type' => 'text'],
                ['key' => 'applicant_attestation', 'label' => 'Applicant Truthfulness Attestation & Notes', 'type' => 'textarea'],
            ],
        ],
        '01.02' => [
            'code' => '01.02', 'folder' => '01 Recruitment & Hiring', 'title' => 'Employee Identification & Emergency Contact', 'type' => 'fields',
            'description' => 'Personal demographic record, I-9/ID verification status, and emergency contact details.',
            'fields' => [
                ['key' => 'dob', 'label' => 'Date of Birth', 'type' => 'date'],
                ['key' => 'home_address', 'label' => 'Home Street Address, City, State, ZIP', 'type' => 'text'],
                ['key' => 'primary_phone', 'label' => 'Primary Mobile Phone', 'type' => 'text'],
                ['key' => 'emergency_name', 'label' => 'Primary Emergency Contact Name & Relationship', 'type' => 'text'],
                ['key' => 'emergency_phone', 'label' => 'Primary Emergency Contact Phone', 'type' => 'text'],
                ['key' => 'secondary_emergency', 'label' => 'Secondary Emergency Contact (Name, Relationship & Phone)', 'type' => 'text'],
                ['key' => 'id_verified', 'label' => 'Government Photo ID & Form I-9 Verified Status', 'type' => 'select', 'options' => ['Pending HR Verification', 'Verified on File']],
            ],
        ],
        '01.03' => [
            'code' => '01.03', 'folder' => '01 Recruitment & Hiring', 'title' => 'Reference Check Record', 'type' => 'fields',
            'description' => 'Verification of professional/character references prior to employment.',
            'fields' => [
                ['key' => 'ref1_details', 'label' => 'Reference #1 (Name, Organization, Phone, Relationship)', 'type' => 'text'],
                ['key' => 'ref1_feedback', 'label' => 'Reference #1 Feedback (Reliability, Conduct, Rehire Eligibility)', 'type' => 'textarea'],
                ['key' => 'ref2_details', 'label' => 'Reference #2 (Name, Organization, Phone, Relationship)', 'type' => 'text'],
                ['key' => 'ref2_feedback', 'label' => 'Reference #2 Feedback (Reliability, Conduct, Rehire Eligibility)', 'type' => 'textarea'],
                ['key' => 'outcome', 'label' => 'Reference Verification Determination', 'type' => 'select', 'options' => ['Satisfactory — Approved', 'Follow-Up Required', 'Unsatisfactory']],
            ],
        ],
        '01.04' => [
            'code' => '01.04', 'folder' => '01 Recruitment & Hiring', 'title' => 'Employment Offer & Acceptance', 'type' => 'fields',
            'description' => 'Documented offer terms, job title, hourly rate, start date, and employee acceptance.',
            'fields' => [
                ['key' => 'job_title', 'label' => 'Offered Job Title / Classification', 'type' => 'text'],
                ['key' => 'employment_type', 'label' => 'Employment Status', 'type' => 'select', 'options' => ['Full-Time', 'Part-Time', 'PRN / On-Call', 'Independent Contractor']],
                ['key' => 'start_date', 'label' => 'Effective Start Date', 'type' => 'date'],
                ['key' => 'pay_rate', 'label' => 'Authorized Compensation / Hourly Rate', 'type' => 'text'],
                ['key' => 'probation_period', 'label' => 'Probationary Period (e.g., 90 Days)', 'type' => 'text'],
                ['key' => 'acceptance_status', 'label' => 'Offer Acceptance Status', 'type' => 'select', 'options' => ['Accepted by Employee', 'Pending Response', 'Declined']],
                ['key' => 'special_terms', 'label' => 'Conditions of Offer (Background Check, SFN 749, Training)', 'type' => 'textarea'],
            ],
        ],
        '01.05' => [
            'code' => '01.05', 'folder' => '01 Recruitment & Hiring', 'title' => 'Employment Agreement Record', 'type' => 'fields',
            'description' => 'Acknowledgment of employment terms, at-will status, scheduling expectations, and confidentiality.',
            'fields' => [
                ['key' => 'agreement_type', 'label' => 'Agreement Classification', 'type' => 'select', 'options' => ['At-Will Employee Agreement', 'Contractor / QSP Agreement']],
                ['key' => 'effective_date', 'label' => 'Agreement Effective Date', 'type' => 'date'],
                ['key' => 'work_territory', 'label' => 'Assigned Service Area / Region', 'type' => 'text'],
                ['key' => 'key_obligations', 'label' => 'Acknowledged Duties, Conduct & Confidentiality Provisions', 'type' => 'textarea'],
            ],
        ],
        '01.06' => [
            'code' => '01.06', 'folder' => '01 Recruitment & Hiring', 'title' => 'Job Description & Acknowledgment', 'type' => 'fields',
            'description' => 'Role-specific job duties, physical requirements, reporting line, and signed employee acknowledgment.',
            'fields' => [
                ['key' => 'role_title', 'label' => 'Position Title (Caregiver / QSP / CNA / Med Aide / Nurse / Admin)', 'type' => 'text'],
                ['key' => 'reports_to', 'label' => 'Immediate Supervisor / Reports To', 'type' => 'text'],
                ['key' => 'core_duties', 'label' => 'Essential Job Functions & Scope of Practice', 'type' => 'textarea'],
                ['key' => 'acknowledged', 'label' => 'Employee Confirms Receipt & Understanding of Job Description', 'type' => 'select', 'options' => ['Yes — Received & Understood', 'Clarification Requested']],
            ],
        ],

        // 02 Background & Screening
        '02.01' => [
            'code' => '02.01', 'folder' => '02 Background & Exclusion Screening', 'title' => 'Background & Exclusion Screening Record', 'type' => 'fields',
            'description' => 'Documentation of criminal background check, ND abuse/neglect registry, and OIG/SAM exclusion checks.',
            'fields' => [
                ['key' => 'criminal_check_date', 'label' => 'Criminal Background Check Date & Result', 'type' => 'text'],
                ['key' => 'oig_leie_check', 'label' => 'OIG LEIE Federal Exclusion Check Date & Result', 'type' => 'text'],
                ['key' => 'sam_gov_check', 'label' => 'SAM.gov Exclusion Check Date & Result', 'type' => 'text'],
                ['key' => 'registry_check', 'label' => 'ND Nurse Aide / Abuse & Neglect Registry Check', 'type' => 'text'],
                ['key' => 'clearance_status', 'label' => 'Overall Clearance Determination', 'type' => 'select', 'options' => ['Cleared for Direct Care', 'Pending Results', 'Disqualified / Hold']],
                ['key' => 'next_renewal', 'label' => 'Next Scheduled Screening Renewal Date', 'type' => 'date'],
            ],
        ],
        '02.02' => [
            'code' => '02.02', 'folder' => '02 Background & Exclusion Screening', 'title' => 'Screening Renewal & Status Change Log', 'type' => 'table',
            'description' => 'Ongoing monthly OIG/SAM checks and periodic background renewal log.',
            'fields' => [['key' => 'self_disclosure', 'label' => 'Employee Criminal / License Status Change Self-Disclosure Notes', 'type' => 'textarea']],
            'table_columns' => ['Check Date', 'Screening Type (OIG/SAM/Criminal/Registry)', 'Result (Clear/Hit)', 'Verified By', 'Next Due Date', 'Action Taken'],
        ],

        // 03 Credentials & Competency
        '03.01' => [
            'code' => '03.01', 'folder' => '03 Credentials & Competency', 'title' => 'Credential & SFN 749 Verification', 'type' => 'fields',
            'description' => 'Verification of ND QSP SFN 749, CNA/LPN/RN licensure, CPR/First Aid, and expiration tracking.',
            'fields' => [
                ['key' => 'credential_type', 'label' => 'Primary Credential Type', 'type' => 'select', 'options' => ['SFN 749 (ND QSP Competency)', 'CNA — Certified Nursing Assistant', 'LPN — Licensed Practical Nurse', 'RN — Registered Nurse', 'Medication Aide', 'Homemaker / Companion']],
                ['key' => 'license_number', 'label' => 'License / Registry / Provider Number', 'type' => 'text'],
                ['key' => 'issue_date', 'label' => 'Issue / Verification Date', 'type' => 'date'],
                ['key' => 'expiration_date', 'label' => 'Expiration / Renewal Date', 'type' => 'date'],
                ['key' => 'cpr_first_aid', 'label' => 'CPR / First Aid Certification & Expiration Date', 'type' => 'text'],
                ['key' => 'verification_source', 'label' => 'Primary Source Verification Notes', 'type' => 'textarea'],
            ],
        ],
        '03.02' => [
            'code' => '03.02', 'folder' => '03 Credentials & Competency', 'title' => 'Task Competency & Endorsement Record', 'type' => 'fields',
            'description' => 'Verification of hands-on competency for personal care, transfers, infection control, and specialty endorsements.',
            'fields' => [
                ['key' => 'tasks_assessed', 'label' => 'Care Tasks & Endorsements Assessed (ADL, Transfers, Hoyer Lift, Dementia, WPC Med Assist)', 'type' => 'textarea'],
                ['key' => 'assessment_method', 'label' => 'Assessment Method', 'type' => 'select', 'options' => ['Direct Skills Return Demonstration', 'Written Test + Skills Check', 'Supervisory Home Observation']],
                ['key' => 'competency_result', 'label' => 'Competency Outcome', 'type' => 'select', 'options' => ['Competent — Authorized', 'Needs Retraining / Re-evaluation', 'Restricted Scope']],
                ['key' => 'evaluator_name', 'label' => 'Evaluator / RN / Supervisor Name & Credentials', 'type' => 'text'],
            ],
        ],

        // 04 Training Records
        '04.01' => [
            'code' => '04.01', 'folder' => '04 Training Records', 'title' => 'Employee Training Register', 'type' => 'table',
            'description' => 'Cumulative log of mandatory onboarding and annual continuing education trainings.',
            'fields' => [['key' => 'training_year', 'label' => 'Training Year / Cycle', 'type' => 'text']],
            'table_columns' => ['Training Module / Topic', 'Completion Date', 'Hours / Score', 'Certificate on File?', 'Renewal Due', 'Verified By'],
            'default_rows' => [
                ['Agency Orientation & Policies Manual', '', '', '', '', ''],
                ['ND QSP Fraud, Waste & Abuse (FWA)', '', '', '', '', ''],
                ['HIPAA Confidentiality & Privacy', '', '', '', '', ''],
                ['Abuse, Neglect & Critical Incident Reporting', '', '', '', '', ''],
                ['Infection Control & Standard Precautions', '', '', '', '', ''],
                ['NDCPD Medication Training (MOD-06)', '', '', '', '', ''],
                ['Daily MAR & Documentation Integrity', '', '', '', '', ''],
            ],
        ],
        '04.02' => [
            'code' => '04.02', 'folder' => '04 Training Records', 'title' => 'Training Completion Record', 'type' => 'fields',
            'description' => 'Individual completion certificate/attestation record for any agency or external training.',
            'fields' => [
                ['key' => 'course_title', 'label' => 'Training Course / Topic Title', 'type' => 'text'],
                ['key' => 'provider_instructor', 'label' => 'Training Provider / Instructor', 'type' => 'text'],
                ['key' => 'completion_date', 'label' => 'Date Completed', 'type' => 'date'],
                ['key' => 'duration_hours', 'label' => 'Duration (Hours) & Quiz/Assessment Score', 'type' => 'text'],
                ['key' => 'key_takeaways', 'label' => 'Summary of Competencies Covered', 'type' => 'textarea'],
            ],
        ],

        // 05 Medication Competency
        '05.01' => [
            'code' => '05.01', 'folder' => '05 Medication Competency', 'title' => 'Medication Training & Practicum Record', 'type' => 'fields',
            'description' => 'Verification of NDCPD MOD-06 Medication Training study, written test, and practical demonstration.',
            'fields' => [
                ['key' => 'training_source', 'label' => 'Curriculum Completed (e.g., NDCPD MOD-06 Medication Training)', 'type' => 'text'],
                ['key' => 'written_score', 'label' => 'Written Exam Date & Score (%)', 'type' => 'text'],
                ['key' => 'practicum_date', 'label' => 'Practical Return Demonstration Date', 'type' => 'date'],
                ['key' => 'wpc_rules_verified', 'label' => '4 Permitted WPC Activities & 6 Rights Demonstrated?', 'type' => 'select', 'options' => ['Yes — Pass', 'Retraining Required']],
                ['key' => 'instructor_notes', 'label' => 'Instructor / RN Practicum Notes', 'type' => 'textarea'],
            ],
        ],
        '05.02' => [
            'code' => '05.02', 'folder' => '05 Medication Competency', 'title' => 'RN Client-Specific Medication Competency & Authorization', 'type' => 'fields',
            'description' => 'RN evaluation authorizing an employee to perform medication tasks for a named participant.',
            'fields' => [
                ['key' => 'participant_name', 'label' => 'Specific Participant Name', 'type' => 'text'],
                ['key' => 'authorized_level', 'label' => 'Authorized Level', 'type' => 'select', 'options' => ['WPC — Assistance with Self-Administration (Code S)', 'EPCS — RN-Delegated Medication Administration (Code A)']],
                ['key' => 'specific_meds_routes', 'label' => 'Client-Specific Medications, Routes & Special Monitoring', 'type' => 'textarea'],
                ['key' => 'rn_name_license', 'label' => 'Evaluating RN Name & ND License Number', 'type' => 'text'],
                ['key' => 'review_due_date', 'label' => 'Next RN Competency Review Date', 'type' => 'date'],
            ],
        ],
        '05.03' => [
            'code' => '05.03', 'folder' => '05 Medication Competency', 'title' => 'Medication Error Remediation & RN Supervision', 'type' => 'fields',
            'description' => 'Retraining, root-cause review, and RN re-verification following any medication discrepancy or error.',
            'fields' => [
                ['key' => 'incident_ref', 'label' => 'Related Medication Error / MAR Exception Ref #', 'type' => 'text'],
                ['key' => 'remediation_topics', 'label' => 'Remediation & Retraining Topics Covered', 'type' => 'textarea'],
                ['key' => 'supervised_passes', 'label' => 'Supervised Observation Results', 'type' => 'textarea'],
                ['key' => 'reinstatement_status', 'label' => 'Medication Duty Status', 'type' => 'select', 'options' => ['Cleared to Resume Authorized Duties', 'Continued Supervision Required', 'Medication Tasks Suspended']],
            ],
        ],

        // 06 Policy & Compliance
        '06.01' => [
            'code' => '06.01', 'folder' => '06 Policy & Compliance', 'title' => 'Policy Acknowledgment Register', 'type' => 'table',
            'description' => 'Chronological tracking register of policy manuals, updates, and annual re-acknowledgments.',
            'fields' => [['key' => 'register_notes', 'label' => 'Compliance Officer Notes', 'type' => 'textarea']],
            'table_columns' => ['Policy / Document Title', 'Version / Effective Date', 'Date Provided', 'Date Signed', 'Method (Portal/Paper)', 'Verified By'],
        ],
        '06.02' => [
            'code' => '06.02', 'folder' => '06 Policy & Compliance', 'title' => 'Confidentiality & HIPAA Acknowledgment', 'type' => 'fields',
            'description' => 'Binding employee commitment to HIPAA privacy, minimum-necessary access, and zero unauthorized PHI disclosure.',
            'fields' => [
                ['key' => 'hipaa_training_date', 'label' => 'Date HIPAA Privacy & Security Policy Reviewed', 'type' => 'date'],
                ['key' => 'device_security_agree', 'label' => 'I agree to protect portal logins, never share passwords, and immediately report lost devices or privacy incidents.', 'type' => 'select', 'options' => ['Yes — I Agree']],
                ['key' => 'non_disclosure_agree', 'label' => 'I understand my confidentiality obligations continue even after employment ends.', 'type' => 'select', 'options' => ['Yes — I Agree']],
                ['key' => 'remarks', 'label' => 'Additional Notes / Questions', 'type' => 'textarea'],
            ],
        ],
        '06.03' => [
            'code' => '06.03', 'folder' => '06 Policy & Compliance', 'title' => 'Code of Conduct & Policy Acknowledgment', 'type' => 'fields',
            'description' => 'Commitment to ethical care, drug-free workplace, no gifts/loans, anti-fraud integrity, and respectful conduct.',
            'fields' => [
                ['key' => 'conduct_agreed', 'label' => 'I agree to uphold CTFLH professional conduct (no smoking/alcohol/drugs, no gifts/money, no personal business on shift).', 'type' => 'select', 'options' => ['Yes — I Agree']],
                ['key' => 'fwa_agreed', 'label' => 'I agree to uphold zero-tolerance Fraud, Waste & Abuse standards and honest EVV/service documentation.', 'type' => 'select', 'options' => ['Yes — I Agree']],
                ['key' => 'reporting_agreed', 'label' => 'I understand my duty to report abuse, neglect, incidents, or policy breaches without fear of retaliation.', 'type' => 'select', 'options' => ['Yes — I Agree']],
            ],
        ],

        // 07 Supervision & Performance
        '07.01' => [
            'code' => '07.01', 'folder' => '07 Supervision & Performance', 'title' => 'Probationary & Periodic Performance Evaluation', 'type' => 'fields',
            'description' => 'Structured evaluation of care quality, punctuality, documentation/EVV accuracy, and compliance.',
            'fields' => [
                ['key' => 'eval_type', 'label' => 'Evaluation Period', 'type' => 'select', 'options' => ['90-Day Probationary', 'Annual Performance Review', 'Special Supervisory Review']],
                ['key' => 'care_quality_rating', 'label' => 'Participant Care & Dignity Rating', 'type' => 'select', 'options' => ['Exceeds Expectations', 'Meets Expectations', 'Needs Improvement', 'Unsatisfactory']],
                ['key' => 'documentation_evv_rating', 'label' => 'EVV, MAR & Documentation Compliance Rating', 'type' => 'select', 'options' => ['Exceeds Expectations', 'Meets Expectations', 'Needs Improvement', 'Unsatisfactory']],
                ['key' => 'reliability_rating', 'label' => 'Punctuality, Attendance & Communication Rating', 'type' => 'select', 'options' => ['Exceeds Expectations', 'Meets Expectations', 'Needs Improvement', 'Unsatisfactory']],
                ['key' => 'strengths', 'label' => 'Key Strengths & Commendations', 'type' => 'textarea'],
                ['key' => 'development_goals', 'label' => 'Growth Goals & Training Plan for Next Period', 'type' => 'textarea'],
                ['key' => 'employee_comments', 'label' => 'Employee Comments', 'type' => 'textarea'],
            ],
        ],
        '07.02' => [
            'code' => '07.02', 'folder' => '07 Supervision & Performance', 'title' => 'Supervisory Meeting & Recognition Record', 'type' => 'fields',
            'description' => 'Log of one-on-one supervision sessions, coaching, field check-ins, or employee commendations.',
            'fields' => [
                ['key' => 'meeting_type', 'label' => 'Record Type', 'type' => 'select', 'options' => ['Routine Supervision Check-In', 'Field Observation Visit', 'Coaching / Support Session', 'Employee Recognition / Commendation']],
                ['key' => 'topics_discussed', 'label' => 'Topics Discussed / Recognition Details', 'type' => 'textarea'],
                ['key' => 'action_items', 'label' => 'Agreed Follow-Up Actions & Next Check-In Date', 'type' => 'textarea'],
            ],
        ],
        '07.03' => [
            'code' => '07.03', 'folder' => '07 Supervision & Performance', 'title' => 'Performance Improvement & Disciplinary Record', 'type' => 'fields',
            'description' => 'Formal verbal/written warning, Performance Improvement Plan (PIP), or suspension documentation.',
            'fields' => [
                ['key' => 'action_level', 'label' => 'Corrective Action Level', 'type' => 'select', 'options' => ['Documented Verbal Coaching', 'First Written Warning', 'Final Written Warning', 'Performance Improvement Plan (PIP)', 'Administrative Suspension']],
                ['key' => 'policy_violated', 'label' => 'Policy / Standard Referenced', 'type' => 'text'],
                ['key' => 'issue_description', 'label' => 'Factual Description of Performance or Conduct Issue', 'type' => 'textarea'],
                ['key' => 'expected_improvement', 'label' => 'Required Corrective Standards & Measurable Timeline', 'type' => 'textarea'],
                ['key' => 'employee_response', 'label' => 'Employee Statement / Comments', 'type' => 'textarea'],
            ],
        ],

        // 08 Scheduling, Timekeeping & EVV
        '08.01' => [
            'code' => '08.01', 'folder' => '08 Scheduling, Timekeeping & EVV', 'title' => 'Weekly Schedule & Timesheet', 'type' => 'table',
            'description' => 'Employee weekly shift log recording participant visits, clock-in/out times, and total hours worked.',
            'fields' => [
                ['key' => 'week_ending', 'label' => 'Pay Week Ending Date', 'type' => 'date'],
                ['key' => 'total_hours', 'label' => 'Total Weekly Hours Claimed', 'type' => 'text'],
            ],
            'table_columns' => ['Date', 'Participant Name', 'Scheduled Shift', 'Actual Time In / Out', 'Total Hours', 'EVV Verified? (Y/N)'],
        ],
        '08.02' => [
            'code' => '08.02', 'folder' => '08 Scheduling, Timekeeping & EVV', 'title' => 'Participant Assignment & Shift Authorization', 'type' => 'fields',
            'description' => 'Formal assignment of caregiver to a participant with authorized hours, care tasks, and emergency contacts.',
            'fields' => [
                ['key' => 'participant_name', 'label' => 'Assigned Participant Name', 'type' => 'text'],
                ['key' => 'authorized_schedule', 'label' => 'Authorized Days & Shift Hours', 'type' => 'text'],
                ['key' => 'care_scope', 'label' => 'Authorized Service Scope & Special Care Instructions', 'type' => 'textarea'],
                ['key' => 'effective_start', 'label' => 'Assignment Effective Date', 'type' => 'date'],
            ],
        ],
        '08.03' => [
            'code' => '08.03', 'folder' => '08 Scheduling, Timekeeping & EVV', 'title' => 'Attendance, Overtime & Leave Request', 'type' => 'fields',
            'description' => 'Request for planned PTO/leave, shift coverage change, or pre-approved overtime.',
            'fields' => [
                ['key' => 'request_type', 'label' => 'Request Type', 'type' => 'select', 'options' => ['Planned Time Off / Leave', 'Sick / Emergency Call-Off', 'Shift Swap / Coverage Change', 'Overtime Pre-Approval Request']],
                ['key' => 'dates_affected', 'label' => 'Dates & Shift Times Affected', 'type' => 'text'],
                ['key' => 'affected_participants', 'label' => 'Affected Participant(s) Requiring Replacement Coverage', 'type' => 'text'],
                ['key' => 'reason_details', 'label' => 'Reason / Additional Details', 'type' => 'textarea'],
                ['key' => 'supervisor_decision', 'label' => 'Supervisor Approval Status (Completed by Management)', 'type' => 'select', 'options' => ['Pending Supervisor Review', 'Approved — Coverage Arranged', 'Denied / Reschedule Needed']],
            ],
        ],
        '08.04' => [
            'code' => '08.04', 'folder' => '08 Scheduling, Timekeeping & EVV', 'title' => 'EVV Exception & Overlapping Service Review', 'type' => 'fields',
            'description' => 'Documentation and justification for missed EVV clock-in/out, GPS mismatch, or schedule overlap.',
            'fields' => [
                ['key' => 'visit_date', 'label' => 'Date of Affected Visit', 'type' => 'date'],
                ['key' => 'participant_name', 'label' => 'Participant Name', 'type' => 'text'],
                ['key' => 'exception_type', 'label' => 'EVV Exception Category', 'type' => 'select', 'options' => ['Missed Clock-In', 'Missed Clock-Out', 'Device / Connectivity Outage', 'GPS Location Variance', 'Overlapping Visit Resolution']],
                ['key' => 'actual_times', 'label' => 'Verified Actual Start & End Time', 'type' => 'text'],
                ['key' => 'explanation', 'label' => 'Detailed Reason for Exception & Supporting Proof', 'type' => 'textarea'],
            ],
        ],
        'EVV-A' => _portal_make_checklist_form('EVV-A', '08 Scheduling, Timekeeping & EVV', 'EVV Daily Staff Checklist (Policy 51 Appendix A)', [
            'Correct individual selected',
            'Service authorization confirmed',
            'Correct service type selected',
            'Correct location recorded',
            'Actual start time recorded',
            'Actual end time recorded',
            'Service tasks documented',
            'Service note completed',
            'Any missed or interrupted service documented',
            'EVV exception reported, if applicable',
        ], 'staff_file'),
        'EVV-B' => [
            'code' => 'EVV-B', 'folder' => '08 Scheduling, Timekeeping & EVV', 'title' => 'EVV Exception & Manual Correction Form (Policy 51 Appendix B)', 'type' => 'fields',
            'description' => 'Official CTFH-COM-EVV-001 Appendix B form for missed clock-in/out, device/connectivity issues, and supervisor-approved manual EVV corrections.',
            'fields' => [
                ['key' => 'exception_ref', 'label' => 'Exception Reference #', 'type' => 'text'],
                ['key' => 'individual_name_id', 'label' => 'Individual Name / ID', 'type' => 'text'],
                ['key' => 'service_date', 'label' => 'Date of Service', 'type' => 'date'],
                ['key' => 'orig_start', 'label' => 'Original EVV Start Time', 'type' => 'text'],
                ['key' => 'orig_end', 'label' => 'Original EVV End Time', 'type' => 'text'],
                ['key' => 'req_start', 'label' => 'Requested Start Time', 'type' => 'text'],
                ['key' => 'req_end', 'label' => 'Requested End Time', 'type' => 'text'],
                ['key' => 'service_location', 'label' => 'Service Location (Start & End Address for Therap)', 'type' => 'text'],
                ['key' => 'exception_type', 'label' => 'Type of Exception', 'type' => 'select', 'options' => ['Missed clock-in', 'Missed clock-out', 'Device malfunction', 'Connectivity failure', 'Incorrect service information', 'Other']],
                ['key' => 'reason_for_exception', 'label' => 'Reason for Exception', 'type' => 'textarea'],
                ['key' => 'supporting_docs', 'label' => 'Supporting Documentation Reviewed', 'type' => 'textarea'],
                ['key' => 'supervisor_findings', 'label' => 'Supervisor\'s Findings & Approval (Yes / No / Further Investigation Required)', 'type' => 'textarea'],
                ['key' => 'sys_admin_correction', 'label' => 'System Administrator / Person Making Correction & Date of System Correction', 'type' => 'text'],
            ],
        ],
        'EVV-C' => _portal_make_checklist_form('EVV-C', '08 Scheduling, Timekeeping & EVV', 'Monthly EVV & Billing Audit Checklist (Policy 51 Appendix C)', [
            'EVV records available for applicable services',
            'Correct individual identification',
            'Correct staff identification',
            'Service dates accurate',
            'Location information recorded',
            'Actual start and end times recorded',
            'Correct service type recorded',
            'Service authorizations verified',
            'Service notes support visits',
            'Manual corrections documented',
            'Overlapping visits investigated',
            'Duplicate claims reviewed',
            'Billing units verified',
            'EVV and billing reconciled',
            'Corrective actions assigned',
        ], 'staff_file'),

        // 09 Driver & Vehicle
        '09.01' => [
            'code' => '09.01', 'folder' => '09 Driver & Vehicle', 'title' => 'Driver & Vehicle Authorization', 'type' => 'fields',
            'description' => 'Verification of valid driver\'s license, auto insurance, and authorization to transport participants.',
            'fields' => [
                ['key' => 'dl_state_exp', 'label' => 'Driver\'s License State & Expiration Date', 'type' => 'text'],
                ['key' => 'insurance_carrier_exp', 'label' => 'Auto Insurance Carrier & Policy Expiration Date', 'type' => 'text'],
                ['key' => 'vehicle_info', 'label' => 'Vehicle Make, Model, Year & License Plate', 'type' => 'text'],
                ['key' => 'transport_authorized', 'label' => 'Authorized to Transport Participants?', 'type' => 'select', 'options' => ['Yes — Authorized', 'No — Non-Driving Role Only', 'Pending Verification']],
                ['key' => 'driving_agreement', 'label' => 'Driver Safety Attestation (No distracted/impaired driving, seatbelts mandatory, immediate citation reporting)', 'type' => 'select', 'options' => ['Acknowledged & Agreed']],
            ],
        ],
        '09.02' => [
            'code' => '09.02', 'folder' => '09 Driver & Vehicle', 'title' => 'Vehicle Safety Inspection & Accident Report', 'type' => 'fields',
            'description' => 'Routine vehicle safety check or immediate report of any traffic incident during work hours.',
            'fields' => [
                ['key' => 'report_mode', 'label' => 'Record Purpose', 'type' => 'select', 'options' => ['Routine Vehicle Safety Inspection', 'Motor Vehicle Accident / Incident Report']],
                ['key' => 'vehicle_condition', 'label' => 'Safety Check (Brakes, Tires, Lights, Seatbelts, Mirrors, Registration)', 'type' => 'textarea'],
                ['key' => 'incident_details', 'label' => 'Accident Date, Location, Police Report #, Injuries & Participant Status (if applicable)', 'type' => 'textarea'],
            ],
        ],

        // 10 Incidents & Investigations
        '10.01' => [
            'code' => '10.01', 'folder' => '10 Employee Incidents & Investigations', 'title' => 'Employee Incident & Complaint Report', 'type' => 'fields',
            'description' => 'Report of workplace injury, unsafe home hazard, harassment, compliance concern, or employee grievance.',
            'fields' => [
                ['key' => 'incident_category', 'label' => 'Category', 'type' => 'select', 'options' => ['Workplace Injury / Exposure', 'Unsafe Home Environment', 'Compliance / FWA Concern', 'Employee Grievance / Harassment', 'Privacy / Security Breach', 'Other']],
                ['key' => 'event_datetime', 'label' => 'Date, Time & Location', 'type' => 'text'],
                ['key' => 'factual_narrative', 'label' => 'Factual Description of Event or Concern', 'type' => 'textarea'],
                ['key' => 'immediate_steps', 'label' => 'Immediate Actions Taken & Medical Attention (if any)', 'type' => 'textarea'],
            ],
        ],
        '10.02' => [
            'code' => '10.02', 'folder' => '10 Employee Incidents & Investigations', 'title' => 'Witness Statement & Employee Interview', 'type' => 'fields',
            'description' => 'Signed employee statement recorded as part of an internal agency review or investigation.',
            'fields' => [
                ['key' => 'case_ref', 'label' => 'Investigation / Incident Reference #', 'type' => 'text'],
                ['key' => 'interview_date', 'label' => 'Date & Interviewer Name', 'type' => 'text'],
                ['key' => 'employee_statement', 'label' => 'Complete Factual Account', 'type' => 'textarea'],
            ],
        ],
        '10.03' => [
            'code' => '10.03', 'folder' => '10 Employee Incidents & Investigations', 'title' => 'Investigation Findings & Decision', 'type' => 'fields',
            'description' => 'Management record of investigation evidence, determination, and personnel action.',
            'fields' => [
                ['key' => 'case_ref', 'label' => 'Case / Incident Reference #', 'type' => 'text'],
                ['key' => 'evidence_summary', 'label' => 'Summary of Evidence & Interviews', 'type' => 'textarea'],
                ['key' => 'determination', 'label' => 'Finding', 'type' => 'select', 'options' => ['Substantiated', 'Unsubstantiated', 'Partially Substantiated', 'Referred to Regulatory Authority']],
                ['key' => 'decision_actions', 'label' => 'Management Decision & Required Actions', 'type' => 'textarea'],
            ],
        ],
        '10.04' => [
            'code' => '10.04', 'folder' => '10 Employee Incidents & Investigations', 'title' => 'Corrective Action & Retraining Follow-Up', 'type' => 'fields',
            'description' => 'Verification that assigned retraining, supervision, or corrective actions were completed.',
            'fields' => [
                ['key' => 'related_ref', 'label' => 'Related CAP / Warning Reference #', 'type' => 'text'],
                ['key' => 'retraining_completed', 'label' => 'Retraining / Corrective Steps Verified Complete', 'type' => 'textarea'],
                ['key' => 'followup_outcome', 'label' => 'Follow-Up Verification Status', 'type' => 'select', 'options' => ['Closed — Standards Met', 'Extended Monitoring', 'Escalated']],
            ],
        ],

        // 11 Separation & Offboarding
        '11.01' => [
            'code' => '11.01', 'folder' => '11 Separation & Offboarding', 'title' => 'Separation & Exit Interview', 'type' => 'fields',
            'description' => 'Documentation of voluntary resignation or separation, final shift date, and exit feedback.',
            'fields' => [
                ['key' => 'separation_type', 'label' => 'Separation Type', 'type' => 'select', 'options' => ['Voluntary Resignation', 'End of Assignment', 'Involuntary Termination', 'Mutual Separation']],
                ['key' => 'last_day_worked', 'label' => 'Final Shift / Separation Effective Date', 'type' => 'date'],
                ['key' => 'exit_feedback', 'label' => 'Exit Interview Feedback & Suggestions', 'type' => 'textarea'],
                ['key' => 'rehire_eligible', 'label' => 'Eligible for Rehire? (Management)', 'type' => 'select', 'options' => ['Pending HR Review', 'Yes', 'No']],
            ],
        ],
        '11.02' => [
            'code' => '11.02', 'folder' => '11 Separation & Offboarding', 'title' => 'Offboarding & Access Revocation Checklist', 'type' => 'fields',
            'description' => 'Policy 13 verification confirming immediate portal/EVV deactivation, badge return, and PHI clearance.',
            'fields' => [
                ['key' => 'portal_revoked', 'label' => 'Staff Portal, Therap & EVV Account Access Revoked', 'type' => 'select', 'options' => ['Completed', 'Pending']],
                ['key' => 'property_returned', 'label' => 'ID Badge, Keys, Devices & Participant Paperwork Returned', 'type' => 'select', 'options' => ['Completed', 'Not Applicable', 'Pending']],
                ['key' => 'final_notes_verified', 'label' => 'All Final Shift Notes, MARs & Timesheets Submitted', 'type' => 'select', 'options' => ['Verified Complete', 'Pending Items']],
                ['key' => 'offboarding_notes', 'label' => 'Offboarding Audit Notes & Final Pay Address Confirmed', 'type' => 'textarea'],
            ],
        ],

        // 12 Corrective Tracking
        '12.01' => [
            'code' => '12.01', 'folder' => '12 Corrective Tracking', 'title' => 'Missing Documentation & Corrective Action Tracker', 'type' => 'table',
            'description' => 'Active compliance tracker for missing or expiring personnel file items and due dates.',
            'fields' => [['key' => 'tracker_summary', 'label' => 'Compliance Audit Notes', 'type' => 'textarea']],
            'table_columns' => ['Item / Document Missing', 'File Section', 'Identified Date', 'Due Date', 'Assigned Owner', 'Date Resolved & Verified'],
        ],
    ];
}

/**
 * Daily MAR (CTFLH-MAR-01) Codes, Training Guide & Competency Items
 */
function portal_mar_catalog(): array
{
    return [
        'form_code' => 'CTFLH-MAR-01',
        'task_codes' => [
            'S' => 'S — Assistance with Self-Administration (WPC: open container, position, fluid, recap)',
            'A' => 'A — Medication Administration (Authorized / RN-Delegated Personnel ONLY)',
        ],
        'outcome_codes' => [
            'C' => 'C — Completed as ordered',
            'R' => 'R — Refused by participant (log Exception & notify)',
            'M' => 'M — Missed / Omitted dose (log Exception & notify)',
            'H' => 'H — Held per authorized instruction (document reason & who instructed)',
            'U' => 'U — Medication unavailable / out of stock (log Exception & notify)',
            'N' => 'N — Not observed / not confirmed (log Exception)',
        ],
        'guide_sections' => [
            ['title' => '1. Purpose & Scope (WPC vs. EPCS)', 'body' => 'Use CTFLH-MAR-01 daily for every participant receiving authorized medication assistance (WPC — Code S) or RN-delegated administration (EPCS — Code A). Under WPC, caregivers may ONLY open the container, help position the participant, provide water/fluid, and recap/store the container. Never pour, measure, crush, or administer medications without explicit RN delegation.'],
            ['title' => '2. Before Every Medication Task (Six Rights)', 'body' => 'Perform hand hygiene, verify active service authorization, check allergies on the MAR header, and triple-check the Six Rights against the original pharmacy label: Right Participant, Right Medication, Right Dose, Right Route, Right Time, and Right Documentation.'],
            ['title' => '3. Completing the Scheduled MAR (Page 1)', 'body' => 'Chart immediately AFTER the task—never pre-chart before the dose is taken. Record exact Actual Time, Task Code (S or A), Outcome Code (C, R, M, H, U, or N), your Staff Initials, and any Exception ID or clinical note.'],
            ['title' => '4. Correcting Entries (Zero White-Out / Audit Trail)', 'body' => 'Per Policy 45, NEVER erase, use correction fluid, or silently overwrite a signed MAR entry. In this portal, submitted MAR entries are locked; any correction or late entry must be logged as a timestamped Audit-Trail Amendment with reason and initials.'],
            ['title' => '5. PRN Medications, Refusals & Exceptions (Page 2)', 'body' => 'For PRN ("as needed") medications, document the exact symptom/reason, actual time, task/outcome code, AND mandatory follow-up time and participant response. Every Refusal (R), Missed dose (M), Held dose (H), Unavailable med (U), or Discrepancy must be logged in the Exceptions table with who was notified and instructions received.'],
            ['title' => '6. Controlled Medications, Emergencies & Handover', 'body' => 'Verify controlled substance shift counts on 04-F/04-G and reference the count ID on the MAR. For severe allergic reaction, breathing distress, overdose, or unresponsiveness: call 911 immediately (administer naloxone if authorized/indicated), then notify Supervisor/RN and file an Incident Report.'],
        ],
        'competency_items' => [
            1 => 'Distinguishes WPC Assistance with Self-Administration (Code S) from Medication Administration (Code A) and stays strictly within authorized scope',
            2 => 'Demonstrates proper hand hygiene, allergy verification, and all Six Rights against original pharmacy container labels',
            3 => 'Accurately completes Scheduled Medication entries (Page 1) immediately after task without pre-charting',
            4 => 'Correctly applies Task Codes (S/A) and Outcome Codes (C/R/M/H/U/N) and records legible initials',
            5 => 'Properly documents PRN medications including symptoms, timing, and post-dose follow-up response (Page 2)',
            6 => 'Correctly logs Refusals, Missed Doses, Errors, and Discrepancies in the Exceptions table and notifies Supervisor/RN promptly',
            7 => 'Follows Policy 45 audit-trail correction rules (no erasures, no backdating, transparent late/amended entries)',
            8 => 'Demonstrates controlled medication count accountability, emergency 911 escalation, and HIPAA confidentiality',
        ],
    ];
}

/**
 * NDCPD Medication Training Manual (MOD-.06-Medication-Training.pdf, March 2016)
 */
function portal_med_training_catalog(): array
{
    return [
        'title'   => 'NDCPD Medication Training Manual (Module 06)',
        'source'  => 'North Dakota Center for Persons with Disabilities (Minot State University) • March 2016',
        'units'   => [
            ['unit' => 'Unit I',   'page' => 1,  'title' => 'General Information & Role Overview', 'summary' => 'Explains North Dakota medication assistance training standards, participant safety principles, legal boundaries, and scope of unlicensed assistive personnel vs. licensed nurses.'],
            ['unit' => 'Unit II',  'page' => 8,  'title' => 'Staff Responsibility & The Medication Cycle', 'summary' => 'Covers the complete 5-step medication cycle: Observation, Reporting, Administration/Assistance, Documentation, and Monitoring for therapeutic effects or side effects.'],
            ['unit' => 'Unit III', 'page' => 20, 'title' => 'Medication Knowledge & The Six Rights', 'summary' => 'Reviews prescription labels, generic vs. brand names, abbreviations, dosage forms, and rigorous verification of the Six Rights (Person, Medication, Dose, Route, Time, Documentation).'],
            ['unit' => 'Unit IV',  'page' => 27, 'title' => 'Effects of Medication, Side Effects & Interactions', 'summary' => 'Explains desired therapeutic effects, predictable side effects, severe allergic reactions (anaphylaxis), drug-drug and drug-food interactions, and when to seek emergency care.'],
            ['unit' => 'Unit V',   'page' => 35, 'title' => 'Standard Precautions for Infection Control', 'summary' => 'Details proper handwashing, glove usage, clean medication preparation surfaces, bloodborne pathogen precautions, and cross-contamination prevention.'],
            ['unit' => 'Unit VI',  'page' => 40, 'title' => 'Oral, Sublingual, Buccal & Liquid Procedures + Legal Issues', 'summary' => 'Step-by-step safe assistance with tablets, capsules, sublingual/buccal doses, and liquids (meniscus reading), plus HIPAA, consent, and legal accountability.'],
            ['unit' => 'Unit VII', 'page' => 50, 'title' => 'Special Procedures: New Meds, Away from Home, Verbal Orders & PRN', 'summary' => 'Protocols for verifying new pharmacy orders, packaging meds for outings/leave of absence, handling RN/prescriber orders (unlicensed staff do not take verbal orders), and PRN follow-up.'],
            ['unit' => 'Unit VIII','page' => 55, 'title' => 'Special Issues: Swallowing Difficulty, Refusals & Medication Errors', 'summary' => 'Safe positioning for dysphagia, never hiding meds in food without authorization, respecting a participant\'s right to refuse (while reporting), and immediate non-punitive error escalation.'],
            ['unit' => 'Unit IX',  'page' => 60, 'title' => 'Medication & Behavior Change', 'summary' => 'Monitoring psychotropic and behavioral medications objectively, tracking baseline behaviors, and avoiding chemical restraint misuse.'],
            ['unit' => 'Unit X',   'page' => 63, 'title' => 'Medication Observation & Major Drug Categories', 'summary' => 'Reference guide to cardiovascular, respiratory, endocrine/diabetes, neurological/seizure, psychotropic, gastrointestinal, antibiotic, and analgesic drug classes and key red flags.'],
            ['unit' => 'Appendix I','page' => 69,'title' => 'Non-Oral Route Procedures (Eye, Ear, Nasal, Inhaler, Nebulizer, Topical, Patch, Rectal/Vaginal)', 'summary' => 'Detailed clinical procedure checklists for eye drops/ointments, ear drops, nasal sprays, metered-dose inhalers, nebulizers, transdermal patches (removing old patch first!), topicals, and suppositories.'],
            ['unit' => 'Appendices II–III', 'page' => 81, 'title' => 'Glossary & Self-Check Exercise Answer Keys', 'summary' => 'Standard medical/pharmacology terminology glossary and feedback answer keys for self-study verification.'],
        ],
    ];
}
