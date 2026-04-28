import DepartmentController from './DepartmentController'
import VisitorController from './VisitorController'

const Api = {
    DepartmentController: Object.assign(DepartmentController, DepartmentController),
    VisitorController: Object.assign(VisitorController, VisitorController),
}

export default Api