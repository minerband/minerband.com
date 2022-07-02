import axios from 'axios';

/**
 *
 * @param name
 * @returns {Promise}
 */
export function fetchCoins(name) {
    return axios({
        method: 'get',
        url: '/api/coins',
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
export function fetchSingleCoin(slug) {
    return axios({
        method: 'get',
        url: '/api/coins',
        params: {
            slug
        }
    });
}