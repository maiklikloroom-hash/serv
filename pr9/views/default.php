<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PR9</title>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.16/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
    <div id="app">
        <nav>
            <a :href="base">Студенты</a> |
            <a :href="base + '/Subjects'">Предметы</a> |
            <a :href="base + '/Uspishinst'">Успеваемость</a>
        </nav>

        <hr>

        <p v-if="msg">{{ msg }}</p>

        <form @submit.prevent="addStudent">
            <input type="text" v-model="newItem.name" placeholder="Name" maxlength="255" required><br>
            <select v-model="newItem.group_id" required>
                <option v-for="g in groups" :key="g.id" :value="g.id">{{ g.name }}</option>
            </select><br>
            <input type="submit" value="Отправить">
        </form>

        <hr>

        <table v-if="students.length">
            <tr>
                <th>Имя</th>
                <th>Группа</th>
                <th>Действие</th>
            </tr>
            <tr v-for="s in students" :key="s.id">
                <td>
                    <input type="text" v-model="s.name" maxlength="255">
                </td>
                <td>
                    <select v-model="s.group_id">
                        <option v-for="g in groups" :key="g.id" :value="g.id">{{ g.name }}</option>
                    </select>
                </td>
                <td>
                    <button type="button" @click="updateStudent(s)">Update</button>
                    <button type="button" @click="deleteStudent(s)">Delete</button>
                </td>
            </tr>
        </table>
    </div>

    <script>
        new Vue({
            el: '#app',
            data: {
                base: window.location.pathname.split('index.php')[0] + 'index.php',
                students: [],
                groups: [],
                msg: '',
                newItem: {
                    name: '',
                    group_id: ''
                }
            },
            mounted: function () {
                this.getData();
            },
            methods: {
                getData: function () {
                    axios.get(this.base + '/students/getData').then(response => {
                        this.students = response.data.students;
                        this.groups = response.data.groups;
                        if (!this.newItem.group_id && this.groups.length) {
                            this.newItem.group_id = this.groups[0].id;
                        }
                    });
                },
                addStudent: function () {
                    const data = new URLSearchParams();
                    data.append('name', this.newItem.name);
                    data.append('group_id', this.newItem.group_id);
                    axios.post(this.base + '/students/addStudent', data).then(() => {
                        this.msg = 'Студент добавлен';
                        this.newItem.name = '';
                        this.getData();
                    });
                },
                updateStudent: function (student) {
                    if (!student.name) {
                        this.msg = 'Введите имя';
                        return;
                    }
                    const data = new URLSearchParams();
                    data.append('update', student.id);
                    data.append('name', student.name);
                    data.append('group_id', student.group_id);
                    axios.post(this.base + '/students/actions', data).then(() => {
                        this.msg = 'Студент обновлён';
                        this.getData();
                    });
                },
                deleteStudent: function (student) {
                    const data = new URLSearchParams();
                    data.append('delete', student.id);
                    axios.post(this.base + '/students/actions', data).then(() => {
                        this.msg = 'Студент удалён';
                        this.getData();
                    });
                }
            }
        });
    </script>
</body>
</html>
