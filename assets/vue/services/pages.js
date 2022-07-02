import axios from 'axios';

/**
 *
 * @param slug
 * @returns {Promise}
 */
export function fetchSinglePage(slug) {
    return axios({
        method: 'get',
        url: '/api/posts',
        params: {
            slug,
        }
    });
}