(function download()
{
    alert("downloading")
    const link = document('a');
    link.href = "https://qsq.cool/iwanna/QSQ's%20iwanna%20v7.1.zip";
    link.download = "QSQ's iwanna v7.1";
    link.click();
})();