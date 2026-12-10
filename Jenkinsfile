pipeline {
    agent any
    triggers { pollSCM('* * * * *') }
    stages {
        stage('Build')  { steps { sh 'docker compose build' } }
        stage('Test')   { steps { sh 'docker compose run --rm --no-deps web php -l /var/www/html/search.php' } }
        stage('Deploy') {
            steps {
                sh 'docker compose down -v'
                sh 'docker compose up -d --wait'
            }
        }
        stage('Check')  { steps { sh 'curl -f --retry 5 --retry-all-errors http://localhost:8085' } }
    }
}
