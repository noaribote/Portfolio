export default class ProjectReadmeModel {
    async load(readmeUrl) {
        const githubUrl = new URL(readmeUrl);
        if (githubUrl.hostname !== 'github.com') throw new Error('URL GitHub invalide.');

        const match = githubUrl.pathname.match(/^\/([^/]+)\/([^/]+)\/blob\/([^/]+)\/(.+)$/);
        if (!match) throw new Error('Le lien du README GitHub est invalide.');

        const [, owner, repo, branch, filePath] = match;
        const rawUrl = new URL(`https://raw.githubusercontent.com/${owner}/${repo}/${branch}/${filePath}`);
        const response = await fetch(rawUrl);
        if (!response.ok) throw new Error(`Le README est indisponible (${response.status}).`);

        return { markdown: await response.text(), baseUrl: rawUrl };
    }
}
