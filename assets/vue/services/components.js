import axios from 'axios';

/**
 * @param page
 * @param name
 * @param brandName
 * @return {Promise}
 */
export function fetchComponents(page = 1, name = null, brandName = null, componentName = null) {
    return axios({
        method: 'get',
        url: '/api/components',
        params: {
            page,
            name,
            "brand.name": brandName,
        }
    });
}

/**
 *
 * @param name
 * @returns {Promise}
 */
export function fetchSingleComponent(name) {
    return axios({
        method: 'get',
        url: '/api/components',
        params: {
            name,
        }
    });
}