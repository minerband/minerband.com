import axios from 'axios';

/**
 *
 * @param name
 * @param coinSlug
 * @returns {Promise}
 */
export function fetchPools(name = null, coinSlug = null) {
    return axios({
        method: 'get',
        url: '/api/pools',
        params: {
            name,
            "coin.slug": coinSlug
        }
    });
}

/**
 *
 * @param slug
 * @returns {Promise}
 */
export function fetchSinglePool(slug) {
    return axios({
        method: 'get',
        url: '/api/pools',
        params: {
            slug
        }
    });
}