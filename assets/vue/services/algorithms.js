import axios from 'axios';

/**
 *
 * @param name
 * @returns {Promise}
 */
export function fetchAlgorithms(name) {
    return axios({
        method: 'get',
        url: '/api/algorithms',
        params: {
            name
        }
    });
}

/**
 *
 * @param slug
 * @returns {Promise}
 */
export function fetchSingleAlgorithm(slug) {
    return axios({
        method: 'get',
        url: '/api/algorithms',
        params: {
            slug
        }
    });
}