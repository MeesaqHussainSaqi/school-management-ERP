import BaseService from './BaseService'
import type { AxiosRequestConfig, AxiosResponse, AxiosError } from 'axios'

export interface ApiRequestConfig<T = any> extends AxiosRequestConfig<T> {
    showSuccessToast?: boolean
    showErrorToast?: boolean
    signal?: AbortSignal
}

const ApiService = {
    fetchData<Response = unknown, Request = Record<string, unknown>>(
        param: ApiRequestConfig<Request>
    ) {
        return new Promise<AxiosResponse<Response>>((resolve, reject) => {
            BaseService(param)
                .then((response: AxiosResponse<Response>) => resolve(response))
                .catch((errors: AxiosError) => reject(errors))
        })
    },
}

export default ApiService
