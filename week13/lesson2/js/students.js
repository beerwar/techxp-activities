document.addEventListener("alpine:init", () => {
    Alpine.data("studentList", () => ({
        search: "",
        students: [],

        init() {
            this.students = JSON.parse(this.$el.dataset.students);
            this.search = this.$el.dataset.search;
        },

        matches(student) {
            return student.full_name.toLowerCase().includes(this.search.trim().toLowerCase());
        },

        get matchingStudents() {
            return this.students.filter(student => this.matches(student));
        },

        sortLink(key, direction) {
            const params = new URLSearchParams({
                sort: key,
                dir: direction,
                q: this.search
            });

            return "students.php?" + params;
        }
    }));
});
