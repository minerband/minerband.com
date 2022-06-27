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
 * @param id
 * @returns {Promise}
 */

export function fetchSingleBrand(id) {
    return axios({
        method: 'get',
        url: '/api/brands/' + id,
    });
}