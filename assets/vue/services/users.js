import axios from 'axios';

/**
 *
 * @param id
 * @returns {Promise}
 */
export function fetchSingleUser(id) {
    return axios({
        method: 'get',
        url: '/api/users/' + id,
    });
}