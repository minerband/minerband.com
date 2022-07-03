import axios from 'axios';

/**
 * @return {Promise}
 */
export function fetchBrands() {
    return axios({
        method: 'get',
        url: '/api/brands',
    });
}

/**
 *
 * @param slug
 * @returns {Promise}
 */
export function fetchSingleBrand(slug) {
    return axios({
        method: 'get',
        url: '/api/brands',
        params: {
            slug
        }
    });
}