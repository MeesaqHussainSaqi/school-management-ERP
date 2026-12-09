import {
    CreateResponse,
    GetPaginatedResponse,
    TableQueries,
} from '@/@types/common'
import ApiService from './ApiService'
import type {
    AttendanceType,
    MarkAttendancePayload,
    StudentAttendanceRecord,
} from '@/@types/attendance'

export async function apiGetStudentsForAttendance(params: {
    class_id: number | string
    section_id: number | string
    campus_id: number | string
    academic_year: string
    date?: string
}) {
    return ApiService.fetchData<{
        results: { values: StudentAttendanceRecord[] }
    }>({
        url: '/attendance/students',
        method: 'post',
        data: params,
        showSuccessToast: false,
    })
}

export async function apiMarkAttendance(data: MarkAttendancePayload) {
    return ApiService.fetchData<CreateResponse<any>>({
        url: '/attendance/mark',
        method: 'post',
        data,
    })
}

export async function apiGetAttendanceByDate(params: {
    class_id: number | string
    section_id: number | string
    date: string
    attendance_type?: 'daily' | 'class_wise'
    period_number?: number
}) {
    return ApiService.fetchData<{
        results: { values: AttendanceType[] }
    }>({
        url: '/attendance/by-date',
        method: 'post',
        data: params,
        showSuccessToast: false,
    })
}

export async function apiGetAttendanceReport(params: TableQueries & {
    class_id?: number | string
    section_id?: number | string
    student_id?: number | string
    start_date?: string
    end_date?: string
}) {
    return ApiService.fetchData<GetPaginatedResponse<AttendanceType>>({
        url: '/attendance/report',
        method: 'post',
        data: params,
        showSuccessToast: false,
    })
}
