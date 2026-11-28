// COLLECTION PAGES (E-Journals, Theses and Dissertation, Research Repository)
// Submits the form automatically when a filter or the sort option changes.

const libraryForm = document.getElementById("libraryForm");

if (libraryForm) {

    libraryForm.addEventListener("change", function (event) {

        const target = event.target;

        if (target.matches('input[type="checkbox"], select')) {
            libraryForm.submit();
        }

    });

}
