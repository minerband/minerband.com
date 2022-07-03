import axios from 'axios';

/**
 * @return {Promise}
 */
export function fetchConstructors() {
    return axios({
        method: 'get',
        url: '/api/constructors',
    });
}

/**
 *
 * @param slug
 * @returns {Promise}
 */
export function fetchSingleConstructor(slug) {
    return axios({
        method: 'get',
        url: '/api/constructors',
        params: {
            slug
        }
    });
}