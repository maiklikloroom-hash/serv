const url = 'api/index.php/Api';

const api = {
    methods: {
        load: function (path, params) {
            return axios.get(url + path, { params: params }).then(response => {
                if (typeof response.data !== 'object') {
                    throw new Error();
                }
                Object.assign(this, response.data);
            }).catch(() => {
                this.error = 'Нет связи с сервером';
            });
        },
        send: function (path, data, message) {
            this.msg = '';
            this.error = '';
            return axios.post(url + path, new URLSearchParams(data)).then(response => {
                if (response.data !== true) {
                    this.error = 'Заполните все поля';
                    return false;
                }
                this.msg = message;
                this.getData();
                return true;
            }).catch(() => {
                this.error = 'Нет связи с сервером';
                return false;
            });
        }
    }
};

const students = {
    mixins: [api],
    data: function () {
        return {
            students: [],
            groups: [],
            newItem: { name: '', group_id: '' },
            msg: '',
            error: ''
        };
    },
    mounted: function () {
        this.getData();
    },
    methods: {
        getData: function () {
            this.load('/students').then(() => {
                if (!this.newItem.group_id && this.groups.length) {
                    this.newItem.group_id = this.groups[0].id;
                }
            });
        },
        add: function () {
            this.send('/addStudent', this.newItem, 'Студент добавлен').then(ok => {
                if (ok) {
                    this.newItem.name = '';
                }
            });
        },
        update: function (s) {
            this.send('/updateStudent', { update: s.id, name: s.name, group_id: s.group_id }, 'Студент обновлён');
        },
        remove: function (s) {
            this.send('/deleteStudent', { delete: s.id }, 'Студент удалён');
        }
    },
    template: `
        <section>
            <h2>Студенты</h2>
            <p class="msg" v-if="msg">{{ msg }}</p>
            <p class="error" v-if="error">{{ error }}</p>
            <form class="card" @submit.prevent="add">
                <input type="text" v-model="newItem.name" placeholder="Имя" maxlength="255" required>
                <select v-model="newItem.group_id" required>
                    <option v-for="g in groups" :key="g.id" :value="g.id">{{ g.name }}</option>
                </select>
                <button type="submit">Добавить</button>
            </form>
            <table v-if="students.length">
                <thead>
                    <tr><th>Имя</th><th>Группа</th><th>Действие</th></tr>
                </thead>
                <tbody>
                    <tr v-for="s in students" :key="s.id">
                        <td><input type="text" v-model="s.name" maxlength="255"></td>
                        <td>
                            <select v-model="s.group_id">
                                <option v-for="g in groups" :key="g.id" :value="g.id">{{ g.name }}</option>
                            </select>
                        </td>
                        <td class="actions">
                            <button type="button" @click="update(s)">Update</button>
                            <button type="button" class="danger" @click="remove(s)">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>
    `
};

const subjects = {
    mixins: [api],
    data: function () {
        return {
            subjects: [],
            name: '',
            msg: '',
            error: ''
        };
    },
    mounted: function () {
        this.getData();
    },
    methods: {
        getData: function () {
            this.load('/subjects');
        },
        add: function () {
            this.send('/addSubject', { name: this.name }, 'Предмет добавлен').then(ok => {
                if (ok) {
                    this.name = '';
                }
            });
        },
        update: function (s) {
            this.send('/updateSubject', { update: s.id, name: s.name }, 'Предмет обновлён');
        },
        remove: function (s) {
            this.send('/deleteSubject', { delete: s.id }, 'Предмет удалён');
        }
    },
    template: `
        <section>
            <h2>Предметы</h2>
            <p class="msg" v-if="msg">{{ msg }}</p>
            <p class="error" v-if="error">{{ error }}</p>
            <form class="card" @submit.prevent="add">
                <input type="text" v-model="name" placeholder="Название предмета" maxlength="255" required>
                <button type="submit">Добавить</button>
            </form>
            <table v-if="subjects.length">
                <thead>
                    <tr><th>Предмет</th><th>Действие</th></tr>
                </thead>
                <tbody>
                    <tr v-for="s in subjects" :key="s.id">
                        <td><input type="text" v-model="s.name" maxlength="255"></td>
                        <td class="actions">
                            <button type="button" @click="update(s)">Update</button>
                            <button type="button" class="danger" @click="remove(s)">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>
    `
};

const uspishnist = {
    mixins: [api],
    data: function () {
        return {
            records: [],
            students: [],
            subjects: [],
            newItem: { student_id: '', subject_id: '', grade: '' },
            q: '',
            msg: '',
            error: ''
        };
    },
    mounted: function () {
        this.getData();
    },
    methods: {
        getData: function () {
            this.load('/records', { q: this.q }).then(() => {
                if (!this.newItem.student_id && this.students.length) {
                    this.newItem.student_id = this.students[0].id;
                }
                if (!this.newItem.subject_id && this.subjects.length) {
                    this.newItem.subject_id = this.subjects[0].id;
                }
            });
        },
        reset: function () {
            this.q = '';
            this.getData();
        },
        add: function () {
            this.send('/addRecord', this.newItem, 'Оценка добавлена').then(ok => {
                if (ok) {
                    this.newItem.grade = '';
                }
            });
        },
        update: function (r) {
            this.send('/updateRecord', { update: r.id, student_id: r.student_id, subject_id: r.subject_id, grade: r.grade }, 'Оценка обновлена');
        },
        remove: function (r) {
            this.send('/deleteRecord', { delete: r.id }, 'Оценка удалена');
        }
    },
    template: `
        <section>
            <h2>Успеваемость</h2>
            <p class="msg" v-if="msg">{{ msg }}</p>
            <p class="error" v-if="error">{{ error }}</p>
            <form class="card" @submit.prevent="add">
                <select v-model="newItem.student_id" required>
                    <option v-for="s in students" :key="s.id" :value="s.id">{{ s.name }}</option>
                </select>
                <select v-model="newItem.subject_id" required>
                    <option v-for="s in subjects" :key="s.id" :value="s.id">{{ s.name }}</option>
                </select>
                <input type="number" v-model="newItem.grade" placeholder="Оценка" min="0" max="100" required>
                <button type="submit">Добавить</button>
            </form>
            <form class="card" @submit.prevent="getData">
                <input type="text" v-model="q" placeholder="Поиск">
                <button type="submit">Найти</button>
                <button type="button" class="light" @click="reset">Сбросить</button>
            </form>
            <table v-if="records.length">
                <thead>
                    <tr><th>Студент</th><th>Предмет</th><th>Оценка</th><th>Действие</th></tr>
                </thead>
                <tbody>
                    <tr v-for="r in records" :key="r.id">
                        <td>
                            <select v-model="r.student_id">
                                <option v-for="s in students" :key="s.id" :value="s.id">{{ s.name }}</option>
                            </select>
                        </td>
                        <td>
                            <select v-model="r.subject_id">
                                <option v-for="s in subjects" :key="s.id" :value="s.id">{{ s.name }}</option>
                            </select>
                        </td>
                        <td><input type="number" v-model="r.grade" min="0" max="100"></td>
                        <td class="actions">
                            <button type="button" @click="update(r)">Update</button>
                            <button type="button" class="danger" @click="remove(r)">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>
    `
};

const app = new Vue({
    router: new VueRouter({
        routes: [
            { path: '/students', component: students },
            { path: '/subjects', component: subjects },
            { path: '/uspishnist', component: uspishnist },
            { path: '*', redirect: '/students' }
        ]
    }),
    el: '.wr',
    methods: {
        page: function (path) {
            if (this.$route.path !== path) {
                this.$router.replace(path);
            }
        }
    }
});
