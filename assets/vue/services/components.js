import axios from 'axios';

/**
 * @param page
 * @param brandName
 * @return {Promise}
 */
export function fetchComponents(page = 1, name = "", brandName = null) {
    return axios({
        method: 'get',
        url: '/api/components',
        params: {
            page,
            "brand.name": brandName,
        }
    });
}

/**
 *
 * @param id
 * @returns {Promise}
 */
export function fetchSingleComponent(id) {
    return axios({
        method: 'get',
        url: '/api/components/' + id,
    });
}