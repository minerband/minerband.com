import axios from 'axios';

/**
 *
 * @param username
 * @returns {Promise}
 */
export function fetchSingleUser(username) {
    return axios({
        method: 'get',
        url: '/api/users',
        params: {
            username,
        }
    });
}