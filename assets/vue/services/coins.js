import axios from 'axios';

/**
 *
 * @param name
 * @param poolSlug
 * @returns {Promise}
 */
export function fetchCoins(name = null, poolSlug = null) {
    return axios({
        method: 'get',
        url: '/api/coins',
        params: {
            name,
            "pool.slug": poolSlug,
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