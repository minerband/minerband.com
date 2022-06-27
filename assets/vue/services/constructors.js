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
 * @param id
 * @returns {Promise}
 */
export function fetchSingleConstructor(id) {
    return axios({
        method: 'get',
        url: '/api/constructors/' + id,
    });
}