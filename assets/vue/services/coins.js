import axios from 'axios';

/**
 * @return {Promise}
 */
export function fetchCoins() {
    return axios({
        method: 'get',
        url: '/api/coins',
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