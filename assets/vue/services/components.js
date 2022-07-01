import axios from 'axios';

/**
 * @param page
 * @param name
 * @param brandName
 * @param slug
 * @return {Promise}
 */
export function fetchComponents(page = 1, name = null, brandName = null, slug = null) {
    return axios({
        method: 'get',
        url: '/api/components',
        params: {
            page,
            name,
            "brand.name": brandName,
            slug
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