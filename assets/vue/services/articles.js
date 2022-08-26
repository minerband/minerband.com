import axios from 'axios';

/**
 * @return {Promise}
 */
export function fetchArticles() {
    return axios({
        method: 'get',
        url: 'http://localhost:8080/https://coinjournal.net/fr/actualites/feed/',
    });
}

/**
 *
 * @param slug
 * @returns {Promise}
 */

export function fetchSingleArticle(slug) {
    return axios({
        method: 'get',
        url: '/api/articles',
        params: {
            slug
        }
    });
}