const major = Number(process.versions.node.split('.')[0]);

if (major < 20) {
    console.error(
        `Node ${process.versions.node} is too old for Vite 8 (need Node 20+).\n`
        + 'Either install Node 22 in WSL (nvm / NodeSource), or run:\n'
        + '  ./scripts/frontend-build.sh',
    );
    process.exit(1);
}