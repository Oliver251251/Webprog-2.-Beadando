async function SharePost(link) {
  try {
    await navigator.clipboard.writeText(clearUrl(link));
    alert("Link vágólapra másolva!");
  } catch (err) {
    console.error('Nem sikerült a másolás: ', err);
  }
}

async function ShareComment(link, id) {
  try {
    await navigator.clipboard.writeText(clearUrl(link) + "/#" + id);
    alert("Link vágólapra másolva!");
  } catch (err) {
    console.error('Nem sikerült a másolás: ', err);
  }
}

///Ha már odagörgetett a poszhoz és másolunk akkor azt az id-t is másolja és meghal, ez letisztítja az urlt
function clearUrl(link) {

  const parts = link.split('/#');
  if (!isNaN(parts[parts.length - 1])) {
    parts.pop();
  }

  return parts.join('/');

}