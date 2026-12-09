<?php

namespace App\Http\Requests;

use App\Models\StudentProfile;
use Illuminate\Validation\Rule;
use App\RelationsResolver\StudentRelationResolver;

class StudentProfileRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return match (true) {
            $this->isMethod('POST') && ($this->routeIs('students.create') || $this->is('api/students/create')) => $this->createRules(),
            $this->isMethod('POST') && ($this->routeIs('students.index') || $this->is('api/students')) => $this->getByCampusRules(),
            //add for getById
            $this->isMethod('GET') && $this->routeIs('student.profile.info') => $this->getByIdRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            $this->isMethod('GET') => $this->getRules(),
            default => [],
        };
    }

    /**
     * Validation rules for creating a student
     */
    protected function createRules(): array
    {
        return [
            // Basic Information
            'personal_info' => 'nullable|array',
            'personal_info.first_name' => 'required|string|max:255',
            'personal_info.middle_name' => 'nullable|string|max:255',
            'personal_info.last_name' => 'required|string|max:255',
            'personal_info.father_name' => 'required|string|max:255',
            'personal_info.mother_name' => 'required|string|max:255',
            'personal_info.date_of_birth' => 'required|date|before:today',
            'personal_info.gender' => 'required|in:male,female,other',
            'personal_info.blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'personal_info.birth_place' => 'nullable|string|max:255',

            // Identification
            'personal_info.cnic_b_form' => 'nullable|string|max:20|unique:student_profiles,cnic_b_form',
            'personal_info.passport_number' => 'nullable|string|max:50',
            'personal_info.country_id' => 'required|exists:lov_countries,id',
            'personal_info.religion' => 'nullable|string|max:100',
            'personal_info.mother_tongue' => 'nullable|string|max:100',

            // Contact Information
            'personal_info.student_email' => 'nullable|email|max:255',
            'personal_info.student_phone' => 'nullable|string|max:20',
            'personal_info.permanent_address' => 'nullable|string',
            'personal_info.city_id' => 'nullable|exists:lov_cities,id',
            'personal_info.province_id' => 'nullable|exists:lov_provinces,id',

            // Medical Information
            'personal_info.medical_conditions' => 'nullable|string',
            'personal_info.allergies' => 'nullable|string',
            'personal_info.special_needs' => 'nullable|string',
            'personal_info.disabilities' => 'nullable|string',

            // Media Files
            'personal_info.student_photo' => 'nullable|string|max:255',
            'personal_info.remarks' => 'nullable|string',
            'personal_info.settings' => 'nullable|array',

            // Enrollment fields
            'enrollment' => 'nullable|array',
            'enrollment.student_profile_id' => 'nullable|exists:student_profiles,id',
            'enrollment.school_id' => 'nullable|exists:schools,id',
            'enrollment.campus_id' => 'nullable|exists:campuses,id',
            'enrollment.class_id' => 'nullable|exists:classes,id',
            'enrollment.section_id' => 'nullable|exists:sections,id',
            'enrollment.admission_number' => 'nullable|string|max:50',
            'enrollment.roll_number' => 'nullable|string|max:20',
            'enrollment.academic_year' => 'nullable|string|max:20',
            'enrollment.enrollment_date' => 'nullable|date',
            'enrollment.enrollment_end_date' => 'nullable|date|after_or_equal:enrollment.enrollment_date',
            'enrollment.enrollment_type' => 'nullable|in:new_admission,promotion,transfer_in,transfer_campus,re_admission',
            'enrollment.previous_enrollment_id' => 'nullable|exists:student_enrollments,id',
            'enrollment.previous_school_name' => 'nullable|string|max:255',
            'enrollment.previous_school_details' => 'nullable|string',
            'enrollment.status' => 'nullable|in:active,promoted,transferred,graduated,suspended,expelled,dropped_out,on_leave',
            'enrollment.left_date' => 'nullable|date',
            'enrollment.leaving_reason' => 'nullable|string',
            'enrollment.leaving_certificate_number' => 'nullable|string|max:100',
            'enrollment.leaving_certificate_date' => 'nullable|date',
            'enrollment.fee_discount_percentage' => 'nullable|numeric|min:0|max:100',
            'enrollment.fee_discount_reason' => 'nullable|string|max:255',
            'enrollment.is_scholarship' => 'nullable|boolean',
            'enrollment.scholarship_type' => 'nullable|string|max:255',
            'enrollment.scholarship_amount' => 'nullable|numeric|min:0',
            'enrollment.transport_required' => 'nullable|boolean',
            'enrollment.pickup_point' => 'nullable|string|max:255',
            'enrollment.drop_point' => 'nullable|string|max:255',
            'enrollment.route_number' => 'nullable|string|max:50',
            'enrollment.current_address' => 'nullable|string',
            'enrollment.extra_curricular_activities' => 'nullable|array',
            'enrollment.remarks' => 'nullable|string',
            'enrollment.settings' => 'nullable|array',

            // Guardians
            'guardians' => 'nullable|array',
            'guardians.*.id' => 'nullable|exists:student_guardians,id',
            'guardians.*.guardian_name' => 'required|string|max:255',
            'guardians.*.relation' => 'required|in:father,mother,grandfather,grandmother,uncle,aunt,brother,sister,guardian,other',
            'guardians.*.guardian_type' => 'required|in:primary,secondary,emergency',
            'guardians.*.is_primary_contact' => 'nullable|boolean',
            'guardians.*.cnic' => 'nullable|string|max:20',
            'guardians.*.phone' => 'required|string|max:20',
            'guardians.*.email' => 'nullable|email|max:255',
            'guardians.*.occupation' => 'nullable|string|max:255',
            'guardians.*.can_pickup_student' => 'nullable|boolean',
            'guardians.*.receive_notifications' => 'nullable|boolean',
        ];
    }

    /**
     * Validation rules for updating a student
     */
    protected function updateRules(): array
    {
        $studentProfileId = $this->route('id') ?? $this->input('id');

        return [
            'id' => 'required|integer|exists:student_profiles,id',
            
            // Basic Information
            'personal_info' => 'nullable|array',
            'personal_info.first_name' => 'required|string|max:255',
            'personal_info.middle_name' => 'nullable|string|max:255',
            'personal_info.last_name' => 'required|string|max:255',
            'personal_info.father_name' => 'required|string|max:255',
            'personal_info.mother_name' => 'required|string|max:255',
            'personal_info.date_of_birth' => 'required|date|before:today',
            'personal_info.gender' => 'required|in:male,female,other',
            'personal_info.blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'personal_info.birth_place' => 'nullable|string|max:255',

            // Identification
            'personal_info.cnic_b_form' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('student_profiles', 'cnic_b_form')->ignore($studentProfileId)
            ],
            'personal_info.passport_number' => 'nullable|string|max:50',
            'personal_info.country_id' => 'required|exists:lov_countries,id',
            'personal_info.religion' => 'nullable|string|max:100',
            'personal_info.mother_tongue' => 'nullable|string|max:100',

            // Contact Information
            'personal_info.student_email' => 'nullable|email|max:255',
            'personal_info.student_phone' => 'nullable|string|max:20',
            'personal_info.permanent_address' => 'nullable|string',
            'personal_info.city_id' => 'nullable|exists:lov_cities,id',
            'personal_info.province_id' => 'nullable|exists:lov_provinces,id',

            // Medical Information
            'personal_info.medical_conditions' => 'nullable|string',
            'personal_info.allergies' => 'nullable|string',
            'personal_info.special_needs' => 'nullable|string',
            'personal_info.disabilities' => 'nullable|string',

            // Media Files
            'personal_info.student_photo' => 'nullable|string|max:255',
            'personal_info.remarks' => 'nullable|string',
            'personal_info.settings' => 'nullable|array',

            // Enrollment fields
            'enrollment' => 'nullable|array',
            'enrollment.id' => 'nullable|exists:student_enrollments,id',
            'enrollment.student_profile_id' => 'nullable|exists:student_profiles,id',
            'enrollment.school_id' => 'nullable|exists:schools,id',
            'enrollment.campus_id' => 'nullable|exists:campuses,id',
            'enrollment.class_id' => 'nullable|exists:classes,id',
            'enrollment.section_id' => 'nullable|exists:sections,id',
            'enrollment.admission_number' => 'nullable|string|max:50',
            'enrollment.roll_number' => 'nullable|string|max:20',
            'enrollment.academic_year' => 'nullable|string|max:20',
            'enrollment.enrollment_date' => 'nullable|date',
            'enrollment.enrollment_end_date' => 'nullable|date|after_or_equal:enrollment.enrollment_date',
            'enrollment.enrollment_type' => 'nullable|in:new_admission,promotion,transfer_in,transfer_campus,re_admission',
            'enrollment.previous_enrollment_id' => 'nullable|exists:student_enrollments,id',
            'enrollment.previous_school_name' => 'nullable|string|max:255',
            'enrollment.previous_school_details' => 'nullable|string',
            'enrollment.status' => 'nullable|in:active,promoted,transferred,graduated,suspended,expelled,dropped_out,on_leave',
            'enrollment.left_date' => 'nullable|date',
            'enrollment.leaving_reason' => 'nullable|string',
            'enrollment.leaving_certificate_number' => 'nullable|string|max:100',
            'enrollment.leaving_certificate_date' => 'nullable|date',
            'enrollment.fee_discount_percentage' => 'nullable|numeric|min:0|max:100',
            'enrollment.fee_discount_reason' => 'nullable|string|max:255',
            'enrollment.is_scholarship' => 'nullable|boolean',
            'enrollment.scholarship_type' => 'nullable|string|max:255',
            'enrollment.scholarship_amount' => 'nullable|numeric|min:0',
            'enrollment.transport_required' => 'nullable|boolean',
            'enrollment.pickup_point' => 'nullable|string|max:255',
            'enrollment.drop_point' => 'nullable|string|max:255',
            'enrollment.route_number' => 'nullable|string|max:50',
            'enrollment.current_address' => 'nullable|string',
            'enrollment.extra_curricular_activities' => 'nullable|array',
            'enrollment.remarks' => 'nullable|string',
            'enrollment.settings' => 'nullable|array',

            // Guardians
            'guardians' => 'nullable|array',
            'guardians.*.id' => 'nullable|exists:student_guardians,id',
            'guardians.*.guardian_name' => 'required|string|max:255',
            'guardians.*.relation' => 'required|in:father,mother,grandfather,grandmother,uncle,aunt,brother,sister,guardian,other',
            'guardians.*.guardian_type' => 'required|in:primary,secondary,emergency',
            'guardians.*.is_primary_contact' => 'nullable|boolean',
            'guardians.*.cnic' => 'nullable|string|max:20',
            'guardians.*.phone' => 'required|string|max:20',
            'guardians.*.email' => 'nullable|email|max:255',
            'guardians.*.occupation' => 'nullable|string|max:255',
            'guardians.*.can_pickup_student' => 'nullable|boolean',
            'guardians.*.receive_notifications' => 'nullable|boolean',
        ];
    }

    /**
     * Validation rules for deleting a student
     */
    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:student_profiles,id',
        ];
    }

    /**
     * Validation rules for GetAll requests (POST /api/students)
     */
    protected function getByCampusRules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'query' => 'nullable|string|max:255',
            'filters.status' => 'nullable|string|in:active,inactive,deceased',
            'filters.gender' => 'nullable|string|in:male,female,other',
            'filters.school_id' => 'nullable|integer|exists:schools,id',
            'filters.campus_id' => 'nullable|integer|exists:campuses,id',
            'filters.class_id' => 'nullable|integer|exists:classes,id',
            'filters.section_id' => 'nullable|integer|exists:sections,id',
            'filters.country_id' => 'nullable|integer|exists:lov_countries,id',
            'page_index' => 'nullable|integer|min:1',
            'page_size' => 'nullable|integer|min:1',
            'sort.order_by' => 'nullable|string',
            'sort.order_direction' => 'nullable|string|in:asc,desc',
            'campus_id' => 'nullable|integer|exists:campuses,id',

            'relations' => 'sometimes|nullable|array',
            'relations.*' => [
                'string',
                Rule::in(StudentProfile::allowedRelations()),
            ],
        ];
    }

    /**
     * Validation rules for GET requests (getById, getBySchoolId, getByCampusId)
     */
    protected function getRules(): array
    {
        // Check if we're getting by ID
        if ($this->route('id')) {
            return [
                'id' => 'required|integer|exists:student_profiles,id',
            ];
        }
        
        // If school_id is in query string
        if ($this->has('school_id')) {
            return [
                'school_id' => 'required|integer|exists:schools,id',
                'search' => 'nullable|string|max:255',
                'page_size' => 'nullable|integer|min:1|max:100',
                'page' => 'nullable|integer|min:1',
                'order_by' => 'nullable|string',
                'order_direction' => 'nullable|in:asc,desc',
            ];
        }
        
        // If campus_id is in query string
        if ($this->has('campus_id')) {
            return [
                'campus_id' => 'required|integer|exists:campuses,id',
                'search' => 'nullable|string|max:255',
                'page_size' => 'nullable|integer|min:1|max:100',
                'page' => 'nullable|integer|min:1',
                'order_by' => 'nullable|string',
                'order_direction' => 'nullable|in:asc,desc',
            ];
        }

        // If unique_id is in query string
        if ($this->has('unique_id')) {
            return [
                'unique_id' => 'required|string|max:50',
            ];
        }
        
        return [
            'id' => 'required|integer|exists:student_profiles,id',
        ];
    }

    /**
     * Get rules for getById endpoint.
     *
     * @return array
     */
    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:student_profiles,id',
            'rel'   => 'sometimes|nullable|array',
            'rel.*' => ['string'], // whitelist enforced in resolver, not here
        ];
    }
    public function relations(): array
    {
        return StudentRelationResolver::resolve($this->input('rel', []));
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'personal_info.first_name.required' => 'Student first name is required',
            'personal_info.last_name.required' => 'Student last name is required',
            'personal_info.date_of_birth.required' => 'Date of birth is required',
            'personal_info.date_of_birth.before' => 'Date of birth must be before today',
            'personal_info.gender.required' => 'Gender is required',
            'personal_info.country_id.required' => 'Nationality is required',
            'personal_info.cnic_b_form.unique' => 'This CNIC/B-Form number is already registered',
            'guardians.*.guardian_name.required' => 'Guardian name is required',
            'guardians.*.phone.required' => 'Guardian phone number is required',
        ];
    }
}





